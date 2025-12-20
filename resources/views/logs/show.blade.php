<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Log Viewer</title>

    <style>
        body {
            background-color: #1e1e1e;
            color: #dcdcdc;
            font-family: "Fira Code", monospace;
            margin: 0;
            padding: 20px;
        }

        h1 {
            color: #61dafb;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .log-container {
            background-color: #252526;
            border: 1px solid #333;
            border-radius: 6px;
            padding: 15px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 0 8px rgba(0,0,0,0.5);
        }

        pre {
            margin: 0;
            white-space: pre-wrap;
            word-wrap: break-word;
            line-height: 1.4;
        }

        /* Optional color highlighting */
        .error { color: #ff6b68; }      /* Red for errors */
        .warning { color: #ffb86c; }    /* Orange for warnings */
        .info { color: #8be9fd; }       /* Blue for info */
        .debug { color: #50fa7b; }      /* Green for debugging */
        
        .toolbar {
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn {
            display: inline-block;
            background: #61dafb;
            color: #1e1e1e;
            padding: 8px 16px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.2s ease-in-out;
        }

        .btn:hover {
            background: #4ab8d8;
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <h1>Laravel Log Viewer</h1>
        <a href="{{ route('logs.index') }}" class="btn">Exit</a>
    </div>

    <div class="log-container">
        {{-- Optional: simple severity highlighting --}}
        @php
            $lines = explode("\n", $logContents);
        @endphp
        <pre>
@foreach ($lines as $line)
    @php
        $class = '';
        if (str_contains($line, 'ERROR')) $class = 'error';
        elseif (str_contains($line, 'WARNING')) $class = 'warning';
        elseif (str_contains($line, 'INFO')) $class = 'info';
        elseif (str_contains($line, 'DEBUG')) $class = 'debug';
    @endphp
    <span class="{{ $class }}">{{ $line }}</span>
@endforeach
        </pre>
    </div>
</body>
</html>