<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-8">
        <h1 class="text-3xl font-bold mb-6">Student Profile</h1>
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl mb-4">Personal Information</h2>
            <form>
                <div class="grid grid-cols-2 gap-4">
                    <input type="text" placeholder="First Name" class="border p-2 rounded">
                    <input type="text" placeholder="Last Name" class="border p-2 rounded">
                    <input type="email" placeholder="Email" class="border p-2 rounded">
                    <input type="tel" placeholder="Phone" class="border p-2 rounded">
                </div>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded mt-4">Save</button>
            </form>
        </div>
    </div>
</body>
</html>