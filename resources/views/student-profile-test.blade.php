<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile - SpenSys</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-6xl mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-blue-800">Student Profile</h1>
                <div class="flex gap-3">
                    <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium">
                        <i class="bi bi-download mr-2"></i>Download PDF
                    </button>
                    <button class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium">
                        <i class="bi bi-arrow-left mr-2"></i>Back
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto p-6">
        <form class="space-y-6">
            <!-- Profile Card -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-6">
                    <div class="flex items-center gap-6">
                        <div class="relative">
                            <img id="profilePhoto" src="https://via.placeholder.com/120" alt="Profile" class="w-24 h-24 rounded-full border-4 border-white object-cover">
                            <button type="button" onclick="document.getElementById('photoInput').click()" class="absolute bottom-0 right-0 bg-white text-blue-600 rounded-full p-2 shadow-lg hover:bg-gray-50">
                                <i class="bi bi-camera text-sm"></i>
                            </button>
                            <input type="file" id="photoInput" accept="image/*" class="hidden" onchange="previewPhoto(event)">
                        </div>
                        <div class="text-white">
                            <h2 class="text-2xl font-bold">John Doe</h2>
                            <p class="text-blue-100">LRN: 123456789012</p>
                            <p class="text-blue-100">Grade 11 - STEM</p>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="bi bi-check-circle mr-1"></i>Enrolled
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Personal Information -->
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">Personal Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                            <input type="text" value="John" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Middle Name</label>
                            <input type="text" value="Smith" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                            <input type="text" value="Doe" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date of Birth *</label>
                            <input type="date" value="2005-01-01" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Sex *</label>
                            <select class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="Male" selected>Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Contact Number</label>
                            <input type="text" placeholder="09XXXXXXXXX" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Address Information -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h3 class="text-xl font-bold text-gray-800 mb-6">Address Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">House/Street Address</label>
                        <input type="text" placeholder="123 Main Street" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Barangay</label>
                        <input type="text" placeholder="Sample Barangay" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">City/Municipality</label>
                        <input type="text" placeholder="Nabua" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Province</label>
                        <input type="text" placeholder="Camarines Sur" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>
            </div>

            <!-- Parent/Guardian Information -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h3 class="text-xl font-bold text-gray-800 mb-6">Parent/Guardian Information</h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Father -->
                    <div class="bg-blue-50 rounded-lg p-6">
                        <h4 class="text-lg font-semibold text-blue-800 mb-4">
                            <i class="bi bi-person mr-2"></i>Father's Information
                        </h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                <input type="text" placeholder="Father's Full Name" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Contact Number</label>
                                <input type="text" placeholder="09XXXXXXXXX" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Occupation</label>
                                <input type="text" placeholder="Occupation" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                        </div>
                    </div>

                    <!-- Mother -->
                    <div class="bg-pink-50 rounded-lg p-6">
                        <h4 class="text-lg font-semibold text-pink-800 mb-4">
                            <i class="bi bi-person mr-2"></i>Mother's Information
                        </h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Maiden Name</label>
                                <input type="text" placeholder="Mother's Maiden Name" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Contact Number</label>
                                <input type="text" placeholder="09XXXXXXXXX" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Occupation</label>
                                <input type="text" placeholder="Occupation" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Guardian -->
                <div class="mt-8 bg-gray-50 rounded-lg p-6">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="bi bi-shield-check mr-2"></i>Guardian Information (if applicable)
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Guardian Name</label>
                            <input type="text" placeholder="Guardian's Full Name" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Relationship</label>
                            <input type="text" placeholder="e.g., Aunt, Uncle, Grandparent" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Contact Number</label>
                            <input type="text" placeholder="09XXXXXXXXX" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Requirements Upload -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h3 class="text-xl font-bold text-gray-800 mb-6">
                    <i class="bi bi-cloud-upload mr-2"></i>Upload Requirements
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors">
                        <i class="bi bi-file-earmark-pdf text-4xl text-gray-400 mb-3"></i>
                        <h4 class="font-semibold text-gray-700 mb-2">SF9 (Report Card)</h4>
                        <p class="text-sm text-gray-500 mb-4">Upload your Form 138/SF9</p>
                        <input type="file" accept=".pdf,.jpg,.jpeg,.png" class="hidden" id="sf9">
                        <button type="button" onclick="document.getElementById('sf9').click()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            Choose File
                        </button>
                    </div>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors">
                        <i class="bi bi-file-earmark-text text-4xl text-gray-400 mb-3"></i>
                        <h4 class="font-semibold text-gray-700 mb-2">Birth Certificate</h4>
                        <p class="text-sm text-gray-500 mb-4">PSA Birth Certificate</p>
                        <input type="file" accept=".pdf,.jpg,.jpeg,.png" class="hidden" id="birth">
                        <button type="button" onclick="document.getElementById('birth').click()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            Choose File
                        </button>
                    </div>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors">
                        <i class="bi bi-image text-4xl text-gray-400 mb-3"></i>
                        <h4 class="font-semibold text-gray-700 mb-2">2x2 Photo</h4>
                        <p class="text-sm text-gray-500 mb-4">Recent 2x2 ID Photo</p>
                        <input type="file" accept=".jpg,.jpeg,.png" class="hidden" id="photo">
                        <button type="button" onclick="document.getElementById('photo').click()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            Choose File
                        </button>
                    </div>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors">
                        <i class="bi bi-award text-4xl text-gray-400 mb-3"></i>
                        <h4 class="font-semibold text-gray-700 mb-2">Good Moral Certificate</h4>
                        <p class="text-sm text-gray-500 mb-4">Certificate of Good Moral Character</p>
                        <input type="file" accept=".pdf,.jpg,.jpeg,.png" class="hidden" id="moral">
                        <button type="button" onclick="document.getElementById('moral').click()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            Choose File
                        </button>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end gap-4">
                <button type="button" class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-3 rounded-lg font-semibold transition-colors">
                    <i class="bi bi-x-circle mr-2"></i>Cancel
                </button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors">
                    <i class="bi bi-check-circle mr-2"></i>Save Profile
                </button>
            </div>
        </form>
    </div>

    <script>
        function previewPhoto(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profilePhoto').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>