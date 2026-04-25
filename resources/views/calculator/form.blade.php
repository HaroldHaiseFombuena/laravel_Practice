<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Calculator</title>
</head>

<body>
    <h1>Salary Calculator</h1>
    <form action = "{{ route('salary.result') }}" method = "post">
        @csrf
        <table>
            <tr>
                <td>Name: </td>
                <td><input type = "text" name = "name"> </td>
            </tr>
            <tr>
                <td>Rate: </td>
                <td><input type = "number" name = "rate"> </td>
            </tr>
            <tr>
                <td>Hours Worked: </td>
                <td><input type = "number" name = "hrs"> </td>
            </tr>
            <tr>
                <td><input type = "reset" name = "clear"> </td>
                <td><input type = "submit" name = "compute"> </td>
            </tr>
        </table>
    </form>
  
</body>

</html>