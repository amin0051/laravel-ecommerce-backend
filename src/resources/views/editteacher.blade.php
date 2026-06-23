<!DOCTYPE html>
<html>
<head>

<title>Edit Teacher</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-gray-100">


<div class="max-w-md mx-auto mt-10 bg-white p-6 rounded shadow">


<h2 class="text-2xl font-bold text-center mb-5">

Edit Teacher

</h2>



<form action="{{ route('teacher.update',$edit_teacher->id) }}" method="POST">


@csrf



<input type="text" name="id" value="{{ $edit_teacher->id }}">


<input
type="text"
name="name"
value="{{ $edit_teacher->name }}"
class="w-full border p-2 rounded mb-3"
>


@error('name')

<span class="text-red-500">

{{ $message }}

</span>

@enderror



<input
type="email"
name="email"
value="{{ $edit_teacher->email }}"
class="w-full border p-2 rounded mb-3"
>



@error('email')

<span class="text-red-500">

{{ $message }}

</span>

@enderror




<button
class="w-full bg-blue-600 text-white p-2 rounded">

Update

</button>



</form>


</div>


</body>
</html>