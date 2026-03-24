<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Edit User</title>
</head>

<body class="bg-gray-100">

    <div class="max-w-lg mx-auto mt-10 p-8 bg-white rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-6 text-center">Edit User</h2>

        <form action="{{ url('/api/user/'.$user->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- NAME -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Name</label>
                <input type="text" 
                       name="name" 
                       value="{{ $user->name }}" 
                       required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300">
            </div>

            <!-- EMAIL -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Email</label>
                <input type="email" 
                       name="email" 
                       value="{{ $user->email }}" 
                       required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300">
            </div>

            <!-- PASSWORD -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Password (leave empty to keep same)</label>
                <input type="password" 
                       name="password"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300">
            </div>

            <!-- BUTTON -->
            <button type="submit" 
                    class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
                Update User
            </button>

        </form>
    </div>

</body>

</html>
