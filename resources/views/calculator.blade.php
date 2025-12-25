<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>adit_tidaksukamenghitung</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: radial-gradient(circle at top, #0f2027, #000000 70%);
            font-family: 'Courier New', monospace;
            color: #00ff9c;
        }

        .console {
            background: #0b0f0e;
            border: 2px solid #00ff9c;
            border-radius: 14px;
            box-shadow:
                0 0 25px rgba(0, 255, 156, 0.25),
                inset 0 0 20px rgba(0, 255, 156, 0.1);
        }

        .screen {
            background: #000000;
            color: #00ff9c;
            font-size: 2rem;
            border: 2px solid #00ff9c;
            border-radius: 6px;
            text-align: right;
            padding: 15px;
            margin-bottom: 20px;
            font-family: 'Courier New', monospace;
            text-shadow: 0 0 8px #00ff9c;
        }

        .btn {
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.12s ease;
            border: 1px solid #00ff9c;
            font-family: 'Courier New', monospace;
        }

        .btn:hover {
            box-shadow: 0 0 12px rgba(0, 255, 156, 0.6);
        }

        .btn:active {
            transform: scale(0.92);
            box-shadow: inset 0 0 10px #000;
        }

        .btn-num {
            background: #0f1a17;
            color: #00ff9c;
        }

        .btn-op {
            background: #1a0f0f;
            color: #ff4d4d;
            border-color: #ff4d4d;
            text-shadow: 0 0 6px #ff4d4d;
        }

        .btn-clear {
            background: #101030;
            color: #6ea8ff;
            border-color: #6ea8ff;
            text-shadow: 0 0 6px #6ea8ff;
        }

        .btn-eq {
            background: #003820;
            color: #00ff9c;
            font-size: 1.4rem;
            text-shadow: 0 0 10px #00ff9c;
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen">
    <div class="console p-6 w-96">
        <h1 class="text-center text-xl font-bold mb-4 uppercase tracking-widest text-green-400">
            kalkulator adit
        </h1>

        <form method="POST" action="{{ route('calculate') }}" id="calcForm">
            @csrf
            <input type="text" name="expression" id="expression"
                   value="{{ $expression ?? '' }}" readonly
                   class="screen w-full">

            <div class="grid grid-cols-4 gap-3">

                @foreach([7,8,9,4,5,6,1,2,3,0] as $num)
                    <button type="button" onclick="appendValue('{{ $num }}')"
                        class="btn btn-num p-6 text-lg">
                        {{ $num }}
                    </button>
                @endforeach

                @foreach(['+', '-', '*', '/'] as $op)
                    <button type="button" onclick="appendValue('{{ $op }}')"
                        class="btn btn-op p-6 text-lg">
                        {{ $op }}
                    </button>
                @endforeach

                <button type="button" onclick="clearInput()"
                    class="btn btn-clear col-span-2 p-6 text-lg">
                    C
                </button>

                <button type="submit"
                    class="btn btn-eq col-span-2 p-6">
                    =
                </button>
            </div>
        </form>

        @if(!is_null($result))
            <div class="mt-4 text-center">
                <h2 class="text-2xl font-mono text-green-400 drop-shadow-lg">
                    Hasil: {{ $result }}
                </h2>
            </div>
        @endif
    </div>

    <script>
        function appendValue(val) {
            document.getElementById('expression').value += val;
        }
        function clearInput() {
            document.getElementById('expression').value = '';
        }
    </script>
</body>
</html>
