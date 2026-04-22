<x-layout>
    <h1>Tea details</h1>
    <h2 class="text-4xl bg-blue-600 p-3 rounded-2xl mt-4">{{$tea['name']}}</h2>
    <h3 class="text-4xl bg-blue-600 p-3 rounded-2xl mt-4">{{$tea['price']}}</h3>
     <a href="/teas" class="bg-orange-600 text-white p-2 rounded-lg hover:bg-blue-700">Go Back</a>
</x-layout>