import _ from 'lodash';
import {DateTime} from "luxon";

window._ = _;
window.DateTime = DateTime;

/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */

import axios from 'axios';

window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allows your team to easily build robust real-time web applications.
 */

import Echo from 'laravel-echo';

import Pusher from 'pusher-js';

window.Pusher = Pusher;
// window.Echo = new Echo({
//     broadcaster: 'pusher',
//     key: '3fa2e95f5329ea054214',
//     cluster: 'ap1',
//     forceTLS: true,
// });
console.log('import.meta.env.VITE_REVERB_HOST', import.meta.env.VITE_REVERB_HOST)
window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
    wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
    enabledTransports: ['ws', 'wss'],
});

function playNotificationSound() {
    // Kiểm tra xem trình duyệt có hỗ trợ phát âm thanh tự động hay không
    var hasAutoplaySupport = typeof document.createElement('audio').autoplay === 'boolean';

    // Kiểm tra xem người dùng đã tương tác với trang web hay chưa
    var hasUserInteraction = false;

    function enableSoundOnInteraction() {
        // Kích hoạt phát âm thanh
        var audio = new Audio('/assets/sounds/notification.wav');
        audio.play();

        // Gỡ bỏ hành động tương tác người dùng sau khi đã phát âm thanh
        document.removeEventListener('click', enableSoundOnInteraction);
        document.removeEventListener('keypress', enableSoundOnInteraction);
    }

    // Gắn sự kiện click cho toàn bộ tài liệu
    document.addEventListener('click', enableSoundOnInteraction);

    // Gắn sự kiện keypress cho toàn bộ tài liệu
    document.addEventListener('keypress', enableSoundOnInteraction);

    // Phát âm thanh nếu trình duyệt hỗ trợ phát tự động hoặc nếu người dùng đã tương tác với trang web
    if (hasAutoplaySupport || hasUserInteraction) {
        enableSoundOnInteraction();
    }
}

// Gọi hàm playNotificationSound() khi có thông báo

let userId = document.querySelector('[id="user_id"]').value;
window.Echo.private('App.Models.User.' + userId)
    .notification((notification) => {
        butterup.toast({
            title: notification.title,
            type: notification.icon,
            icon: true,
        });
        playNotificationSound();

        if (Object.hasOwn(notification, 'extra')) {
            if (Object.hasOwn(notification.extra, 'transaction_type')) {
                let transaction_type = notification.extra.transaction_type;
                if (transaction_type === 'deposit') {
                    goToStepDeposit(3);
                    goToStepDeposit(3, 'crypto');
                }
            }
        }
        let transaction_type = notification.extra;
        let now = DateTime.local().setZone('Asia/Ho_Chi_Minh');
        let html = renderNotification(notification.id, notification.title, notification.content, notification.icon, now, false, notification.href);
        $('#notification_list').prepend(html);
        // document.querySelector('[id="btn_play_sound_noti"]').click()
    })

function renderNotification(id, title, content, icon, created_at, is_read = false, href = '#') {
    let iconColor = '';
    const date = DateTime.fromISO(created_at);
    const date_format = date.toFormat('hh:mm:ss d/MM/yyyy')
    switch (icon) {
        case 'success':
            iconColor = 'bg-green';
            break;
        case 'danger':
            iconColor = 'bg-danger';
            break;
        case 'warning':
            iconColor = 'bg-warning';
            break;
        case 'info':
            iconColor = 'bg-info';
            break;
        default:
            iconColor = 'bg-primary';
            break;
    }
    return `
        <div class="list-group-item ${is_read ? '' : 'active'} item-notification" data-notification-id="${id}">
            <div class="row align-items-center">
                <div class="col-auto"><span class="status-dot ${!is_read ? 'status-dot-animated bg-green d-block' : ''}"></span></div>
                <div class="col ">
                    <a href="${href}" class="text-body d-block">${title}</a>
                    <div class="d-block text-muted  mt-n1">
                        ${date_format}
                    </div>
                </div>
            </div>
        </div>
    `;
}

function markAsRead(notification_id) {
    axios.get('/notifications/' + notification_id + '/mark-as-read')
        .then(response => {
            // console.log(response);
        })
        .catch(error => {
            console.log(error);
        })
}

function markAllAsRead() {
    axios.get('/notifications/mark-all-as-read')
        .then(response => {
            console.log(response);
        })
        .catch(error => {
            console.log(error);
        })
}

let next_page_url = null;

function getNotifications() {
    let url = next_page_url ? next_page_url : '/notifications';
    axios.get(url)
        .then(response => {
            let data = response.data;
            let notifications = data.data;
            let html = '';
            notifications.forEach(notification => {
                let is_read = !!notification.read_at;
                html += renderNotification(notification.id, notification.data.title, notification.data.content, notification.data.icon, notification.created_at, is_read, notification.data.href);
            });
            $('#notification_list').append(html);
            if (data.next_page_url != null) {
                next_page_url = data.next_page_url;
            } else {
                next_page_url = null;
                $('#show_more_notification').remove();
            }
        })
        .catch(error => {
            console.log(error);
        })

}

getNotifications();

function goToStepDeposit(step, payment_method = 'bank') {
    console.log(step, payment_method)

    let step1 = document.querySelector('[id="step1_' + payment_method + '"]');
    let step2 = document.querySelector('[id="step2_' + payment_method + '"]');
    let step3 = document.querySelector('[id="step3_' + payment_method + '"]');
    let content_step1 = document.querySelector('[id="content_step1_' + payment_method + '"]');
    let content_step2 = document.querySelector('[id="content_step2_' + payment_method + '"]');
    let content_step3 = document.querySelector('[id="content_step3_' + payment_method + '"]');

    switch (step) {
        case 1:
            step1.classList.add('active');
            step2.classList.remove('active');
            step3.classList.remove('active');
            content_step1.classList.remove('d-none');
            content_step2.classList.add('d-none');
            content_step3.classList.add('d-none');
            break;
        case 2:
            step1.classList.remove('active');
            step2.classList.add('active');
            step3.classList.remove('active');
            content_step1.classList.add('d-none');
            content_step2.classList.remove('d-none');
            content_step3.classList.add('d-none');
            break;
        case 3:
            step1.classList.remove('active');
            step2.classList.remove('active');
            step3.classList.add('active');
            content_step1.classList.add('d-none');
            content_step2.classList.add('d-none');
            content_step3.classList.remove('d-none');
            break;
        default:
            break;
    }
}


// Function goToStepWithdraw - 3 steps
function goToStepWithdraw(step) {
    let step1 = document.querySelector('[id="step1_withdraw"]');
    let step2 = document.querySelector('[id="step2_withdraw"]');
    let step3 = document.querySelector('[id="step3_withdraw"]');
    let content_step1 = document.querySelector('[id="content_step1_withdraw"]');
    let content_step2 = document.querySelector('[id="content_step2_withdraw"]');
    let content_step3 = document.querySelector('[id="content_step3_withdraw"]');

    switch (step) {
        case 1:
            step1.classList.add('active');
            step2.classList.remove('active');
            step3.classList.remove('active');
            content_step1.classList.remove('d-none');
            content_step2.classList.add('d-none');
            content_step3.classList.add('d-none');
            break;
        case 2:
            step1.classList.remove('active');
            step2.classList.add('active');
            step3.classList.remove('active');
            content_step1.classList.add('d-none');
            content_step2.classList.remove('d-none');
            content_step3.classList.add('d-none');
            break;
        case 3:
            step1.classList.remove('active');
            step2.classList.remove('active');
            step3.classList.add('active');
            content_step1.classList.add('d-none');
            content_step2.classList.add('d-none');
            content_step3.classList.remove('d-none');
            break;
        default:
            break;
    }
}


function copyToClipboard(text) {
    console.log('copyToClipboard', text)
    let $temp = jQuery("<input>");
    if (!jQuery("#modal-deposit-qr-bankmate").hasClass('show') && !jQuery("#modal-deposit-crypto").hasClass('show')) {
        console.log('body')
        jQuery("body").append($temp);
        $temp.val(text).select();
    } else {
        if (jQuery("#modal-deposit-qr-bankmate").hasClass('show')) {
            console.log('#content_step2_bank')
            jQuery("#content_step2_bank").append($temp);
        } else if (jQuery("#modal-deposit-crypto").hasClass('show')) {
            console.log('#content_step2_crypto')
            jQuery("#content_step2_crypto").append($temp);
        }
        $temp.val(text).select();
    }
    document.execCommand("copy");
    $temp.remove();
}

$(document).ready(function () {
    $('#mark-all-read').click(function (e) {
        e.preventDefault();
        markAllAsRead();
        $('#notification_list').find('.active').removeClass('active');
        // getNotifications();
    });

    $('#show_more_notification').click(function (e) {
        e.preventDefault();
        getNotifications();
    });

    $('body').on('click', '.item-notification', function (e) {
        let notification_id = $(this).data('notification-id');
        markAsRead(notification_id);
        $(this).removeClass('active');
        // $('#modal-detail-notification').modal('show');
    });

    $('#modal-deposit').on('show.bs.modal', function (e) {
        console.log('show modal');
        goToStepDeposit(1);
    });

    let timer_show_note_deposit_qr = null;
    $('#modal-deposit-qr-bankmate').on('hidden.bs.modal', function (e) {
        clearTimeout(timer_show_note_deposit_qr);
        $('#note-deposit-qr').addClass('d-none');
    });

    // Reset modal khi mở
    $('#modal-withdraw').on('shown.bs.modal', function (e) {
        goToStepWithdraw(1);
        $('[data-code-input]').val('');
        $('#pin_withdraw_value').val('');
        $('#amount_withdraw').val('100,000');
        
        // Focus vào ô đầu tiên
        setTimeout(() => $('[name="pin[0]"]').focus(), 100);
    });

    // Auto focus PIN inputs
    $('[data-code-input]').on('input', function(e) {
        let value = $(this).val();
        
        // Chỉ cho nhập số
        value = value.replace(/[^\d]/g, '');
        
        if (value.length > 1) {
            // Paste nhiều số cùng lúc
            let current_index = parseInt($(this).attr('name').split('[')[1].split(']')[0]);
            let values = value.split('');
            
            for (let i = 0; i < values.length && (current_index + i) < 6; i++) {
                $('[name="pin[' + (current_index + i) + ']"]').val(values[i]);
            }
            
            // Focus vào ô tiếp theo
            let next_index = current_index + values.length;
            if (next_index < 6) {
                $('[name="pin[' + next_index + ']"]').focus();
            }
        } else {
            // Nhập 1 số
            $(this).val(value);
            let current_index = parseInt($(this).attr('name').split('[')[1].split(']')[0]);
            
            if (value && current_index < 5) {
                $('[name="pin[' + (current_index + 1) + ']"]').focus();
            }
        }
        
        // Thu thập PIN
        let pin = '';
        for (let i = 0; i < 6; i++) {
            pin += $('[name="pin[' + i + ']"]').val();
        }
        $('#pin_withdraw_value').val(pin);
    });

    // Backspace - xóa và quay lại ô trước
    $('[data-code-input]').on('keydown', function(e) {
        if (e.key === 'Backspace') {
            let current_index = parseInt($(this).attr('name').split('[')[1].split(']')[0]);
            
            if (this.value === '' && current_index > 0) {
                // Ô rỗng -> quay lại ô trước
                $('[name="pin[' + (current_index - 1) + ']"]').focus();
            }
        }
    });

    // Arrow keys navigation
    $('[data-code-input]').on('keydown', function(e) {
        let current_index = parseInt($(this).attr('name').split('[')[1].split(']')[0]);
        
        if (e.key === 'ArrowLeft' && current_index > 0) {
            $('[name="pin[' + (current_index - 1) + ']"]').focus();
        } else if (e.key === 'ArrowRight' && current_index < 5) {
            $('[name="pin[' + (current_index + 1) + ']"]').focus();
        }
    });

    // Verify PIN
    $('#verify_pin_withdraw').click(function (e) {
        e.preventDefault();
        let pin = $('#pin_withdraw_value').val();
        
        if (pin.length !== 6) {
            butterup.toast({
                title: 'Vui lòng nhập đủ 6 số PIN',
                type: 'error',
                icon: true,
                location: 'top-center'
            });
            return;
        }
        
        $(this).attr('disabled', true).addClass('btn-loading');
        
        $.post("/seller/verify-pin", {
            pin: pin,
            _token: $('[name="_token"]').val()
        })
        .done(function (data) {
            if (data.success) {
                goToStepWithdraw(2);
                $('#amount_withdraw').focus();
            } else {
                butterup.toast({
                    title: data.message || 'Mã PIN không đúng',
                    type: 'error',
                    icon: true,
                    location: 'top-center'
                });
                $('[data-code-input]').val('');
                $('#pin_withdraw_value').val('');
                $('[name="pin[0]"]').focus();
            }
        })
        .fail(function (error) {
            butterup.toast({
                title: error.responseJSON?.message || 'Có lỗi xảy ra',
                type: 'error',
                icon: true,
                location: 'top-center'
            });
        })
        .always(function () {
            $('#verify_pin_withdraw').attr('disabled', false).removeClass('btn-loading');
        });
    });

    // Format số tiền
    $('#amount_withdraw').on('keyup', function () {
        let value = $(this).val();
        value = value.replace(/,/g, '').replace(/\./g, '');
        let value_format = value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        $(this).val(value_format);
    });

    // Withdraw - Step 2 -> Step 3
    $('#next_step_withdraw').click(function (e) {
        e.preventDefault();
        $(this).attr('disabled', true).addClass('btn-loading');
        
        let amount_withdraw = $('#amount_withdraw').val();
        amount_withdraw = amount_withdraw.replace(/,/g, '').replace(/\./g, '');
        amount_withdraw = parseInt(amount_withdraw);
        
        if (isNaN(amount_withdraw) || amount_withdraw < 100000) {
            butterup.toast({
                title: 'Số tiền rút tối thiểu là 100.000đ',
                type: 'error',
                icon: true,
                location: 'top-center'
            });
            $(this).attr('disabled', false).removeClass('btn-loading');
            return;
        }
        
        let pin = $('#pin_withdraw_value').val();
        let csrf_token = $('[name="_token"]').val();
        
        $.post("/seller/withdraw", {
            amount: amount_withdraw,
            pin: pin,
            _token: csrf_token
        })
        .done(function (data) {
            if (data.success) {
                goToStepWithdraw(3);
                butterup.toast({
                    title: data.message || 'Yêu cầu rút tiền thành công',
                    type: 'success',
                    icon: true,
                    location: 'top-center'
                });
            } else {
                butterup.toast({
                    title: data.message,
                    type: 'error',
                    icon: true,
                    location: 'top-center'
                });
            }
        })
        .fail(function (error) {
            butterup.toast({
                title: error.responseJSON?.message || 'Có lỗi xảy ra',
                type: 'error',
                icon: true,
                location: 'top-center'
            });
        })
        .always(function () {
            $('#next_step_withdraw').attr('disabled', false).removeClass('btn-loading');
        });
    });

    $('#amount_deposit').on('keyup', function () {
        console.log('keyup')
        let value = $(this).val();
        value = value.replace(/,/g, '')
        value = value.replace(/\./g, '')
        let value_format = value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        $(this).val(value_format);
    })

    $('#next_step_deposit').click(function (e) {
        e.preventDefault();
        let amount_deposit = document.querySelector('[id="amount_deposit"]').value;
        amount_deposit = amount_deposit.replace(/,/g, '')
        amount_deposit = amount_deposit.replace(/\./g, '')
        amount_deposit = parseInt(amount_deposit);
        console.log('amount_deposit', amount_deposit)
        if (amount_deposit < 20000 || isNaN(amount_deposit)) {
            butterup.toast({
                title: 'Số tiền nạp tối thiểu là 20.000đ',
                type: 'error',
                icon: true,
                location: 'top-center'
            });
        } else {
            let amount_deposit_formatted = amount_deposit.toLocaleString('vi-VN', {style: 'currency', currency: 'VND'});
            let image_qr = document.querySelector('[id="img-qr"]').src;
            image_qr = image_qr.replace('amount_deposit', amount_deposit);
            document.querySelector('[id="step2_amount_deposit_formatted"]').innerHTML = amount_deposit_formatted;
            $('#step2_amount_deposit').attr('data-value', amount_deposit)
            document.querySelector('[id="img-qr"]').src = image_qr;
            document.querySelector('[id="download-qr"]').href = image_qr;
            goToStepDeposit(2);
        }
    });

    $('#btn-confirm-payment-gateway').click(function (e) {
        let paymentGateway = $('input[name="payment-gateway"]:checked').val();
        if (paymentGateway === 'qr') {
            $('#modal-deposit-qr-bankmate').modal('show');
            goToStepDeposit(1, 'bank');
            let current_hour = DateTime.local().setZone('Asia/Ho_Chi_Minh').hour;
            if (current_hour >= 0 && current_hour <= 2) {
                timer_show_note_deposit_qr = setTimeout(() => {
                    $('#note-deposit-qr').removeClass('d-none');
                }, 60000);
            }
        } else {
            $('#modal-deposit-crypto').modal('show');
            goToStepDeposit(1, 'crypto');
            renderNetwork();
        }
    });

    $('#next_step_deposit_crypto').click(function (e) {
        e.preventDefault();
        $(this).addClass('disabled').addClass('btn-loading');
        let url_get_wallet = '/wallet/create-wallet-crypto/' + $('input[name="currency"]:checked').val() + '/' + $('input[name="network"]:checked').val();
        $.get(url_get_wallet)
            .then(function (data) {
                console.log('data', data)
                let wallet = data.wallet;
                let address = wallet.address;
                let currency = wallet.currency;
                let network = wallet.network;
                let qr_code = data.qr;
                $('#img-qr-wallet').attr('src', qr_code);
                $('.network-name').text(network);
                $('.currency-name').text(currency);
                $('.wallet-address').text(address);
                $('#wallet-address-cp').attr('data-value', address);
                goToStepDeposit(2, 'crypto');
            })
            .fail(function (error) {
                console.log('error', error)
                butterup.toast({
                    title: 'loi',
                    type: 'error',
                    icon: true,
                    location: 'top-center'
                });
            })
            .done(() => {
                $(this).removeClass('disabled').removeClass('btn-loading');
            });
    });

    $('.copy-text').click(function (e) {
        e.preventDefault();
        let text = $(this).data('value');
        console.log('text', text)
        copyToClipboard(text);
        butterup.toast({
            title: 'Đã copy',
            type: 'success',
            icon: true,
            location: 'top-center'
        });
    });

    function renderNetwork() {
        $('#list-networks').html('');
        let currency = $('input[name="currency"]:checked');
        let currency_name = currency.val();
        let networks = currency.data('networks');
        console.log('currency_name', currency_name)
        console.log('networks', networks)
        let html = '';
        networks.forEach((item, index) => {
            html += `
                <label class="form-selectgroup-item ">
                                        <input type="radio" name="network" value="${item.network}" class="form-selectgroup-input" data-currency='${currency_name}' ${index === 0 ? 'checked' : ''}/>
                                        <span class="form-selectgroup-label">${item.network}</span>
                                    </label>
            `;
        });
        $('#list-networks').html(html);
    }

    $('input[name="currency"]').change(function (e) {
        renderNetwork();
    })

})