<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Result</title>
</head>

<body>
    <h1>Result</h1>
    <p>Hello, {{ $name }} This is Breakdown of your calculated salary.</p>
    <p>Salary rate: <strong>PHP {{ $rate }}</strong></p>
    <p>Hours Worked: <strong>PHP {{$hrs }}</strong></p>
    <p>Gross Salary: <strong>PHP {{ $salary }}</strong></p>
    <p>Back to <a href = "{{ route('salary.form') }}">Form</a></p>
</body>

</html>