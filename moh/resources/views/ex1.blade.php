<!DOCTYPE html>
<html>
<head>
    <title>Prime Page</title>
</head>
<body>
    <h1>Hello Mohamed 👋</h1>
</body>
</html>


@php
function isPrime($number) {
    if ($number <= 1) return false;

    for ($i = 2; $i <= sqrt($number); $i++) {
        if ($number % $i == 0) {
            return false;
        }
    }
    return true;
}
@endphp

@for ($i = 1; $i <= 100; $i++)
    @if (isPrime($i))
        {{ $i }} <br>
    @endif
@endfor