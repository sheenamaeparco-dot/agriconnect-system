<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Customers') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold">Customer List</h3>
                    <a href="{{ route('customers.create') }}" style="background-color: #1e293b; color: white; padding: 8px 16px; border-radius: 6px; font-weight: bold; font-size: 12px;">
                        ADD CUSTOMER
                    </a>
                </div>

                <table class="w-full border-collapse">
                    <thead>
                        <tr class="text-gray-400 text-xs uppercase tracking-wider border-b">
                            <th class="pb-3 text-center">Name</th>
                            <th class="pb-3 text-center">Gender</th>
                            <th class="pb-3 text-center">Date of Birth</th>
                            <th class="pb-3 text-center">Address</th>
                            <th class="pb-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($customers as $customer)
                            <tr class="border-b last:border-0 hover:bg-gray-50">
                                <td class="py-4 text-center">{{ $customer->name }}</td>
                                <td class="py-4 text-center">{{ $customer->gender }}</td>
                                <td class="py-4 text-center">{{ $customer->date_of_birth }}</td>
                                <td class="py-4 text-center">{{ $customer->address }}</td>
                                <td class="py-4 text-center">
                                    <div class="flex justify-center space-x-2">
                                        <a href="{{ route('customers.show', $customer->id) }}" class="border border-gray-300 px-3 py-1 rounded text-[10px] font-bold uppercase hover:bg-gray-100">View</a>
                                        
                                        <a href="{{ route('customers.edit', $customer->id) }}" 
                                            style="background-color: #1e293b !important; color: white !important; padding: 3px 12px; border-radius: 4px; text-decoration: none; font-weight: bold; font-size: 10px; display: inline-block;">
                                            EDIT
                                        </a>

                                        <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Delete this customer?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-xs font-bold uppercase hover:bg-red-700">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-gray-500">No customers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>