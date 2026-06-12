<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Update Template</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">

        <form method="POST" action="{{ route('templates.update', $template->id) }}" class="bg-white p-6 rounded shadow">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label>Name</label>
                <input name="name" value="{{ $template->name }}" class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label>Subject</label>
                <input name="subject" value="{{ $template->subject }}" class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label>Body</label>

                <div class="flex flex-wrap gap-2 mb-3">
                    <button type="button" class="placeholder-btn bg-blue-100 text-blue-700 px-3 py-1 rounded"
                        data-placeholder="{{ '{' }}{name}}">
                        {{ '{' }}{name}}
                    </button>

                    <button type="button" class="placeholder-btn bg-blue-100 text-blue-700 px-3 py-1 rounded"
                        data-placeholder="{{ '{' }}{city}}">
                        {{ '{' }}{city}}
                    </button>

                    <button type="button" class="placeholder-btn bg-blue-100 text-blue-700 px-3 py-1 rounded"
                        data-placeholder="{{ '{' }}{email}}">
                        {{ '{' }}{email}}
                    </button>

                    <button type="button" class="placeholder-btn bg-blue-100 text-blue-700 px-3 py-1 rounded"
                        data-placeholder="{{ '{' }}{phone}}">
                        {{ '{' }}{phone}}
                    </button>
                </div>

                <textarea id="template-body" name="body" rows="6"
                    class="w-full border p-2 rounded">{{ $template->body }}</textarea>
            </div>

            <button class="bg-green-500 text-white px-4 py-2 rounded">
                Update
            </button>
            <a href="{{ route('templates.index') }}"
                class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-md shadow">
                Back
            </a>
        </form>

    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(function () {

            $('.placeholder-btn').click(function () {

                let textarea = $('#template-body')[0];
                let value = $(this).data('placeholder');

                let start = textarea.selectionStart;
                let end = textarea.selectionEnd;

                let text = $('#template-body').val();

                $('#template-body').val(
                    text.substring(0, start) +
                    value +
                    text.substring(end)
                );

                textarea.focus();
                textarea.selectionStart = textarea.selectionEnd = start + value.length;
            });

        });
    </script>

</x-app-layout>