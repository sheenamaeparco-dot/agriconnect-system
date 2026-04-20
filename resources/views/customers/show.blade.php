<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-10 shadow sm:rounded-lg">
                <h2 class="text-xl font-bold mb-8">Customer Details</h2>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500">Name</label>
                        <p class="text-sm text-gray-800">{{ $customer->name }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500">Gender</label>
                        <p class="text-sm text-gray-800">{{ ucfirst($customer->gender) }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500">Date of Birth</label>
                        <p class="text-sm text-gray-800">{{ $customer->date_of_birth }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500">Address</label>
                        <p class="text-sm text-gray-800">{{ $customer->address }}</p>
                    </div>
                </div>

                <div class="mt-10 flex justify-end space-x-2">
                    <a href="{{ route('customers.edit', $customer->id) }}" style="background-color: #1e293b !important; color: white !important; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 12px; display: inline-block; text-transform: uppercase;">
                        Edit
                    </a>
                    <a href="{{ route('customers.index') }}" class="border px-4 py-2 rounded text-xs font-bold uppercase">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>