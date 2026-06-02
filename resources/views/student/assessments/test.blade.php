<!DOCTYPE html>
<html>
<head>
    <title>Assessment Test</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        /* PAGE LOADER */

        #page-loader {
            position: fixed;
            inset: 0;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            transition: opacity 0.5s ease;
        }

        .loader-spinner {
            width: 60px;
            height: 60px;
            border: 6px solid #dbeafe;
            border-top: 6px solid #2563eb;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {

            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }

        }

    </style>

</head>

<body class="bg-gray-100">

<!-- PAGE LOADER -->
<div id="page-loader">
    <div class="loader-spinner"></div>
</div>

<div class="max-w-4xl mx-auto p-6">

    <h1 class="text-2xl font-bold mb-6 text-center uppercase">
        {{ $type }} Test
    </h1>

    <!-- ✅ IMPORTANT: FORM START -->
    <form method="POST"
          action="{{ route('student.assessments.submit') }}">

        @csrf

        <!-- ✅ SAFE ADDITION (for DB storage) -->
        <input type="hidden"
               name="type"
               value="{{ $type }}">

        @foreach($questions as $q)

            <div class="bg-white p-4 mb-4 rounded shadow">

                <p class="font-bold mb-3">
                    {{ $q->question }}
                </p>

                <label>
                    <input type="radio"
                           name="answers[{{ $q->id }}]"
                           value="A">

                    {{ $q->option_a }}
                </label>

                <br>

                <label>
                    <input type="radio"
                           name="answers[{{ $q->id }}]"
                           value="B">

                    {{ $q->option_b }}
                </label>

                <br>

                <label>
                    <input type="radio"
                           name="answers[{{ $q->id }}]"
                           value="C">

                    {{ $q->option_c }}
                </label>

                <br>

                <label>
                    <input type="radio"
                           name="answers[{{ $q->id }}]"
                           value="D">

                    {{ $q->option_d }}
                </label>

            </div>

        @endforeach

        <button class="bg-blue-600 text-white px-6 py-2 rounded w-full">

            Submit Test

        </button>

    </form>

</div>

<!-- PAGE LOADER SCRIPT -->
<script>

    window.addEventListener('load', function () {

        const loader =
            document.getElementById('page-loader');

        loader.style.opacity = '0';

        setTimeout(() => {

            loader.style.display = 'none';

        }, 500);

    });

</script>

</body>
</html>