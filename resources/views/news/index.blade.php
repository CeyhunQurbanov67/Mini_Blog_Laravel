@include("news.cixis")
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-6">Xəbərlər</h1>
        <div class="mb-6">
            <a href="{{route("news.create")}}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                Yeni Xəbər Əlavə Et
            </a>
        </div>

        <div class="space-y-4">
            @foreach($news as $item)
                <div class="border rounded p-4 shadow-sm bg-white">
                    <h2 class="text-xl font-semibold mb-2">{{ $item->title }}</h2>
                    <div class="mb-4">
                        <p>{{ $item->description }}</p>
                    </div>

                    <div class="flex space-x-2">
                        <a href="{{route("news.edit",$item->id)}}" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">
                            Redaktə Et
                        </a>

                        <form action="{{route("news.delete",$item->id)}}" method="POST">
                            {{csrf_field()}}
                            {{method_field("DELETE")}}
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                Sil
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

