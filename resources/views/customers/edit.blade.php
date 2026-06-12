<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Customer') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                
                <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                    @csrf
                    @method('PUT') <div class="mb-4">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ $customer->nama }}" class="w-full border-gray-300 rounded shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ $customer->email }}" class="w-full border-gray-300 rounded shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label>Nomor HP</label>
                        <input type="text" name="nomor_hp" value="{{ $customer->nomor_hp }}" class="w-full border-gray-300 rounded shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label>Alamat</label>
                        <textarea name="alamat" class="w-full border-gray-300 rounded shadow-sm" required>{{ $customer->alamat }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('customers.index') }}" class="mr-2 px-4 py-2 bg-gray-500 text-white rounded">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update Customer</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>