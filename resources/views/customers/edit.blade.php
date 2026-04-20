<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <h2 class="text-lg font-bold mb-4">Edit Customer</h2>
                
                <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                    @csrf
                    @method('PUT') 

                    <div class="mb-4">
                        <label class="block text-sm font-medium">Name</label>
                        <input type="text" name="name" value="{{ $customer->name }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium">Address</label>
                        <textarea name="address" class="w-full border-gray-300 rounded-md shadow-sm" required>{{ $customer->address }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium">Gender</label>
                        <select name="gender" class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="male" {{ $customer->gender == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ $customer->gender == 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium">Date of Birth</label>
                        <input type="date" name="date_of_birth" value="{{ $customer->date_of_birth }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    
                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('customers.index') }}" class="px-4 py-2 text-sm text-gray-600">Cancel</a>
                        <button type="submit" style="background-color: #1e293b; color: white; padding: 8px 16px; border-radius: 6px; font-weight: bold; font-size: 12px;">
                            UPDATE CUSTOMER
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>