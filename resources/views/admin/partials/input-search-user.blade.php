<select  id="select-search-users" class="form-control" name="filter[user_name]">
    @if(request()->input('filter.user_name', null) && !request()->input('filter.user_id', null))
        <option value="{{ request()->input('filter.user_name') }}" selected>{{ request()->input('filter.user_name') }}</option>
    @endif
</select>

<input name="filter[user_id]" type="hidden" value="{{ request()->input('filter.user_id') }}">

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    <style>
        .select2-result-user {
            display: flex;
            align-items: center;
        }

        .select2-result-user__avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 10px;
        }

        .select2-result-user__avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .select2-result-user__title {
            font-size: 14px;
            font-weight: 500;
        }
    </style>
@endpush
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#select-search-users').select2({
                ajax: {
                    url: '{{ route('admin.members.search') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term,
                            page: params.page || 1
                        }
                    },
                    processResults: function (data, params) {
                        return {
                            results: data.data,
                        }
                    },
                    cache: true
                },
                placeholder: 'Tìm thành viên',
                minimumInputLength: 1,
                templateResult: formatUser,
                templateSelection: function (data) {
                    console.log('data', data)
                    return data.text || data.name;
                },
                escapeMarkup: function (markup) {
                    return markup;
                }

                // templateSelection: formatUserSelection
            });

            function formatUser(user, container) {
                if (user.loading) {
                    return user.text;
                }

                var $container = $(
                    "<div class='select2-result-user clearfix'>" +
                    "<div class='select2-result-user__avatar'><img src='" + user.avatar + "' /></div>" +
                    "<div class='select2-result-user__title'></div>" +
                    "</div>"
                );

                $container.find(".select2-result-user__title").text(user.text);

                return $container;
            }

            $('#select-search-users').on('select2:select', function (e) {
                let data = e.params.data;
                $('input[name="filter[user_id]"]').val(data.id);
            });

            $('#select-search-users').on('select2:unselect', function (e) {
                $('input[name="filter[user_id]"]').val('');
            });
        })
    </script>
@endpush
