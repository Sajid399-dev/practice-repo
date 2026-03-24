<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>All Users</title>
</head>

<body class="bg-gray-100 px-8">

    <div class="w-full mt-10 p-4 bg-white rounded-lg shadow overflow-auto">
        <h2 class="text-2xl font-bold mb-6 text-start">User List</h2>

        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="border px-4 py-2">S.No</th>
                    <th class="border px-4 py-2">Name</th>
                    <th class="border px-4 py-2">Email</th>
                    <th class="border px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                <!-- Example row — you will loop here -->
                @foreach($users as $user)
                <tr class="hover:bg-gray-100">
                    <td class="border px-4 py-2">{{$user->id}}</td>
                    <td class="border px-4 py-2">{{$user->name}}</td>
                    <td class="border px-4 py-2">{{$user->email}}</td>
                    <td class="border px-4 py-2 text-center space-x-3">

                        <a href="{{ url('api/user/'.$user->id.'/edit') }}"
                            class="text-blue-600 hover:text-blue-800 font-medium">
                            Edit
                        </a>
                        <form action="{{ url('/api/user/'.$user->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-red-600 hover:text-red-800 font-medium">
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>

</html>