@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <strong>Please check the form and fix the following:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
