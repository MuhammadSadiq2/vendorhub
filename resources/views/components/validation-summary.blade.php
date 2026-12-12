@if ($errors->any())
    <div role="alert" class="vh-alert border-rose-200 bg-rose-50 text-rose-900">
        <p class="font-semibold">Review the following information and try again.</p>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
