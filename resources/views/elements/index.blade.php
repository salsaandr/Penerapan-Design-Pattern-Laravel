<!DOCTYPE html>
<html>
<head>
    <title>Document Builder</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-5xl mx-auto py-10">

    <h1 class="text-3xl font-bold mb-6">
        📄 Document Component Builder
    </h1>

    <div class="space-y-4">

         <form
            action="{{ route('elements.store') }}"
            method="POST"
        >
            @csrf

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Tipe Komponen
                </label>

                <select
                    id="component-type"
                    name="type"
                    class="border p-2 w-full rounded"
                >
                    <option value="text">Text</option>
                    <option value="image">Image</option>
                    <option value="table">Table</option>
                </select>

            </div>

            <div
                id="dynamic-input"
                class="mb-4"
            >
            </div>

            <button
                class="bg-blue-500 text-white px-4 py-2 rounded"
            >
                Add Component
            </button>

        </form>

        @foreach($elements as $element)

        <div class="bg-white p-5 rounded-xl shadow">

            <div class="font-bold text-lg">

                {{ strtoupper($element->type) }}

            </div>

            <div class="mt-2">

               @if($element->type === 'text')
                    <p>
                        {{ $element->content }}
                    </p>
                @endif

                @if($element->type === 'image')

                    <img
                        src="{{ $element->content }}"
                        class="mt-3 rounded w-64"
                    >

                @endif

                @if($element->type === 'table')

                    @php

                        $rows = explode(
                            "\n",
                            trim($element->content)
                        );

                    @endphp

                    <table
                        class="mt-3 border border-gray-300"
                    >

                        @foreach($rows as $row)

                            <tr>

                                @foreach(explode(',', $row) as $cell)

                                    <td
                                        class="border px-3 py-1"
                                    >
                                        {{ trim($cell) }}
                                    </td>

                                @endforeach

                            </tr>

                        @endforeach

                    </table>

                @endif

            </div>

            <div class="mt-4 flex gap-2">

                <a
                    href="/elements/{{ $element->id }}/analytics"
                    class="bg-blue-500 text-white px-3 py-1 rounded"
                >
                    Analytics
                </a>

                <a
                    href="/elements/{{ $element->id }}/export"
                    class="bg-green-500 text-white px-3 py-1 rounded"
                >
                    Export Object
                </a>

                <a
                    href="/elements/{{ $element->id }}/render"
                    class="bg-purple-500 text-white px-3 py-1 rounded"
                >
                    Render
                </a>

            </div>

        </div>

        @endforeach

    </div>

</div>


<script>

const typeSelect =
    document.getElementById(
        'component-type'
    );

const dynamicInput =
    document.getElementById(
        'dynamic-input'
    );

function renderInput()
{
    const type =
        typeSelect.value;

    if(type === 'text')
    {
        dynamicInput.innerHTML = `
            <label>Text Content</label>

            <textarea
                name="content"
                rows="4"
                class="border p-2 w-full rounded"
            ></textarea>
        `;
    }

    if(type === 'image')
    {
        dynamicInput.innerHTML = `
            <label>Image URL</label>

            <input
                type="text"
                name="content"
                placeholder="https://..."
                class="border p-2 w-full rounded"
            >
        `;
    }

    if(type === 'table')
    {
        dynamicInput.innerHTML = `
            <label>Table Data</label>

            <textarea
                name="content"
                rows="5"
                class="border p-2 w-full rounded"
                placeholder="Nama,NIM
Salsa,2310631170151
Jeongwoo,2310631170000"
            ></textarea>
        `;
    }
}

typeSelect.addEventListener(
    'change',
    renderInput
);

renderInput();

</script>
</body>
</html>