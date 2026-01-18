<!--End of Tawk.to Script-->
<script src="/assets/libs/apexcharts/dist/apexcharts.min.js?1684106062" defer></script>
<script src="/assets/libs/jsvectormap/dist/js/jsvectormap.min.js?1684106062" defer></script>
<script src="/assets/libs/jsvectormap/dist/maps/world.js?1684106062" defer></script>
<script src="/assets/libs/jsvectormap/dist/maps/world-merc.js?1684106062" defer></script>
<!-- Tabler Core -->
<script src="/assets/js/tabler.min.js?1684106062" defer></script>
<script src="/assets/js/demo.min.js?1684106062" defer></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/howler/2.2.4/howler.min.js"
        integrity="sha512-xi/RZRIF/S0hJ+yJJYuZ5yk6/8pCiRlEXZzoguSMl+vk2i3m6UjUO/WcZ11blRL/O+rnj94JRGwt/CHbc9+6EA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="{{ asset('assets/libs/butterup-main/butterup.min.js') }}"></script>

<script>
    $(document).ready(function () {
    let must_login = $('.must-login');
    must_login.click(function (e) {
        e.preventDefault();
        e.stopPropagation();
        Swal.fire({
            title: '',
            text: '{{ __('general.desc-need-login') }}',
            icon: 'warning',
            confirmButtonText: '{{ __('general.need-login') }}',
            showCancelButton: true,
            cancelButtonText: '{{ __('general.button-close') }}',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '/login';
            }
        });
    });
    // find all elements has attribute data-bs-target
    must_login.attr('data-bs-target', 'none').attr('href', '#').attr('data-bs-toggle', 'none');
});
</script>
@vite('resources/js/app.js')
<script src="https://cdn.jsdelivr.net/npm/@tarekraafat/autocomplete.js@10.2.7/dist/autoComplete.min.js"></script>

<script>
    @if(session()->has('flash-error'))
    Swal.fire({
        title: '',
        text: '{{ session()->get('flash-error') }}',
        icon: 'error',
        confirmButtonText: '{{ __('general.button-close') }}'
    })
    @endif
    @if(session()->has('flash-success'))
    Swal.fire({
        title: '',
        text: '{{ session()->get('flash-success') }}',
        icon: 'success',
        confirmButtonText: '{{ __('general.button-close') }}'
    })
    @endif
    @if(session()->has('flash-warning'))
    Swal.fire({
        title: '',
        text: '{{ session()->get('flash-warning') }}',
        icon: 'warning',
        confirmButtonText: '{{ __('general.button-close') }}'
    })
    @endif

    function showModalLoading() {
        Swal.fire({
            title: "{{ __('general.processing') }}",
            html: "{{ __('general.please-wait-no-close') }}",
            // timer: 60000,
            timerProgressBar: true,
            didOpen: () => {
                Swal.showLoading();
            },
            willClose: () => {
            }
        }).then((result) => {

        });
    }

    function hideModelLoading() {
        Swal.close();
    }
</script>
@stack('scripts')
