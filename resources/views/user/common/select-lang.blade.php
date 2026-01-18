<div class="dropdown mt-3">
    <a href="#" class="btn dropdown-toggle w-100" data-bs-toggle="dropdown">
        @if(app()->getLocale() == 'vi')
            <span class="flag flag-country-vn me-1"></span>
            Việt Nam
        @else
            <span class="flag flag-country-us me-1"></span>
            English
        @endif
    </a>
    <div class="dropdown-menu dropdown-menu-arrow ">
        <a class="dropdown-item" href="{{ route('user.change-lang', 'vi') }}">
            <span class="flag flag-country-vn me-1"></span>
            Việt Nam
        </a>
        <a class="dropdown-item" href="{{ route('user.change-lang', 'en') }}">
            <span class="flag flag-country-us me-1"></span>
            English
        </a>
    </div>
</div>
