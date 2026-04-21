@if(session('success'))
    <div
        class="w-full md:w-1/2 lg:w-1/2 mx-auto mt-4 p-4 mb-4 text-green-700 bg-green-100 border border-green-400 rounded-md relative">
        <span class="block text-center">{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()"
            class="absolute text-3xl top-2 right-2 text-green-700 font-bold">&times;</button>
    </div>
@endif
@if(session('error'))
    <div class="w-full md:w-1/2 lg:w-1/2 mx-auto mt-4 p-4 mb-4 text-red-700 bg-red-100 border border-red-400 rounded-md relative">
        <span class="block text-center">{{ session('error') }}</span>
        <button onclick="this.parentElement.remove()"
            class="absolute text-3xl top-2 right-2 text-red-700 font-bold">&times;</button>
    </div>
@endif
@if ($errors->any())
    <div class="w-full md:w-1/2 lg:w-1/2 mx-auto mt-4 p-4 mb-4 bg-red-100 border border-red-400 text-red-700 rounded-md relative">
        <button onclick="this.parentElement.remove()"
            class="absolute text-3xl top-2 right-2 text-red-700 font-bold">&times;</button>
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif