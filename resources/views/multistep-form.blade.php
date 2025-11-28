<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multi-Step Form</title>
    <!-- Tailwind CSS for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">

    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-lg">
        <h2 class="text-3xl font-bold mb-6 text-gray-800 text-center">
            @if($currentStep == 1)
                Step 1: Introduction
            @else
                Step 2: Final Details
            @endif
        </h2>

        <!-- Success Messages -->
        @if (session('success'))
            <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded">
                <p class="font-bold">Success</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <!-- Completion Message -->
        @if (session('status'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                <p class="font-bold">Complete!</p>
                <p>{{ session('status') }}</p>
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                <p class="font-bold">Please check the errors:</p>
                <ul class="list-disc list-inside mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- STEP 1 FORM -->
        @if ($currentStep == 1)
            <form action="{{ route('multistep.step1.post') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="string1">
                        First String
                    </label>
                    <input type="text" name="string1" id="string1" value="{{ old('string1') }}" required
                        class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        placeholder="e.g. User Name">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="string2">
                        Second String
                    </label>
                    <input type="text" name="string2" id="string2" value="{{ old('string2') }}" required
                        class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        placeholder="e.g. Department">
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded focus:outline-none focus:shadow-outline transition duration-200">
                    Next Step &rarr;
                </button>
            </form>
        @endif

        <!-- STEP 2 FORM -->
        @if ($currentStep == 2)
            <form action="{{ route('multistep.step2.post') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="integerValue">
                        Integer Value
                    </label>
                    <input type="number" name="integerValue" id="integerValue" value="{{ old('integerValue') }}" required
                        class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-green-500"
                        placeholder="e.g. 100">
                    <p class="text-xs text-gray-500 mt-2">Entering this value will trigger the second email.</p>
                </div>

                <button type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded focus:outline-none focus:shadow-outline transition duration-200">
                    Submit Final Data
                </button>
            </form>

            <div class="mt-6 text-center border-t pt-4">
                 <p class="text-sm text-gray-600 mb-2">Need to start over?</p>
                 <a href="{{ route('multistep.reset') }}" class="text-indigo-500 hover:text-indigo-800 text-sm font-medium">
                    Reset Form
                 </a>
            </div>
        @endif

    </div>
</body>
</html>
