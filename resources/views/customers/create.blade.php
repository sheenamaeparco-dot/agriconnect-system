<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <h2 class="text-lg font-bold mb-4">Create a Customer</h2>
                <form action="{{ route('customers.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium">Name</label>
                        <input type="text" name="name" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Address</label>
                        <textarea name="address" class="w-full border-gray-300 rounded-md shadow-sm" required></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Gender</label>
                        <select name="gender" class="w-full border-gray-300 rounded-md shadow-sm">
                            <option>Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Date of Birth</label>
                        <input type="date" name="date_of_birth" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    
                    <div class="flex justify-end space-x-2">
                        <button type="submit"style="background-color: #1e293b; color: white; padding: 8px 16px; border-radius: 6px; font-weight: bold; font-size: 12px;">
                        CREATE CUSTOMER
                        </button>

                        <a href="{{ route('customers.index') }}" class="inline-block border border-gray-300 bg-white px-5 py-2 rounded-md text-xs font-semibold uppercase tracking-widest text-gray-700 hover:bg-gray-50 shadow-sm">
                         Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>