<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employees</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h1 class="mb-4">Employees</h1>

    <form id="filterForm" method="get" class="mb-3">
        <div class="row g-2">
            <div class="col-md-4">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name or email">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary">Search</button>
                <button type="button" id="toggleFilters" class="btn btn-outline-secondary ms-2">Advanced</button>
            </div>
        </div>

        <div id="advanced" class="mt-3" style="display: {{ request()->hasAny(['department','position','min_salary','max_salary','hired_from','hired_to']) ? 'block' : 'none' }};">
            <div class="row g-2">
                <div class="col-md-3">
                    <input name="department" value="{{ request('department') }}" class="form-control" placeholder="Department">
                </div>
                <div class="col-md-3">
                    <input name="position" value="{{ request('position') }}" class="form-control" placeholder="Position">
                </div>
                <div class="col-md-2">
                    <input name="min_salary" value="{{ request('min_salary') }}" class="form-control" placeholder="Min salary">
                </div>
                <div class="col-md-2">
                    <input name="max_salary" value="{{ request('max_salary') }}" class="form-control" placeholder="Max salary">
                </div>
            </div>
            <div class="row g-2 mt-2">
                <div class="col-md-3">
                    <label class="form-label small">Hired From</label>
                    <input type="date" name="hired_from" value="{{ request('hired_from') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Hired To</label>
                    <input type="date" name="hired_to" value="{{ request('hired_to') }}" class="form-control">
                </div>
                <div class="col-md-2 align-self-end">
                    <a href="{{ route('employees.index') }}" class="btn btn-link">Reset</a>
                </div>
            </div>
        </div>
    </form>

    <div id="results">
        @include('employees._table')
    </div>
</div>

<script>
    // Toggle advanced filters
    document.getElementById('toggleFilters').addEventListener('click', function(){
        var adv = document.getElementById('advanced');
        adv.style.display = (adv.style.display === 'none' || adv.style.display === '') ? 'block' : 'none';
    });

    // Debounce helper
    function debounce(fn, delay){
        let t;
        return function(...args){
            clearTimeout(t);
            t = setTimeout(() => fn.apply(this, args), delay);
        }
    }

    const form = document.getElementById('filterForm');
    const results = document.getElementById('results');

    // Handle AJAX fetch and replace results
    async function fetchResults(url){
        const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        if (!res.ok) return;
        const html = await res.text();
        results.innerHTML = html;
        bindPaginationLinks();
    }

    // Build URL from form
    function buildUrl(){
        const params = new URLSearchParams(new FormData(form));
        return `${location.pathname}?${params.toString()}`;
    }

    // Intercept form submit
    form.addEventListener('submit', function(e){
        e.preventDefault();
        fetchResults(buildUrl());
    });

    // Debounced inputs (search + advanced inputs)
    form.querySelectorAll('input[type="search"], input[type="text"], input[type="date"]').forEach(el => {
        el.addEventListener('input', debounce(() => fetchResults(buildUrl()), 450));
    });

    // Intercept pagination links inside results
    function bindPaginationLinks(){
        results.querySelectorAll('a[href]').forEach(a => {
            // only intercept internal pagination links
            if (a.getAttribute('href').includes('page=')) {
                a.addEventListener('click', function(e){
                    e.preventDefault();
                    const url = new URL(a.href, location.origin);
                    fetchResults(url.pathname + url.search);
                });
            }
        });
    }

    // Initial bind
    bindPaginationLinks();
</script>
</body>
</html>
