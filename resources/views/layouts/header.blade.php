<header class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-between py-3 mb-4 border-bottom">
    <div class="col-md-3 mb-2 mb-md-0">
        <a href="/" class="d-inline-flex link-body-emphasis text-decoration-none">
            <svg class="bi" width="40" height="32" role="img" aria-label="Bootstrap">
                <use xlink:href="#bootstrap"></use>
            </svg>
        </a>
    </div>
    <div class="col-md-3 text-end">
      <a href="{{ route('logout') }}"
         onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();">
        <button type="button" class="btn btn-outline-primary me-2">Logout</button>
      </a>
      <form id="logout-form-header" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
      </form>
    </div>
</header>
