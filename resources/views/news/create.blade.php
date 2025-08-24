@include("news.cixis")

<form action="{{route("news.save")}}" method="POST">
    {{csrf_field()}}
    <div style="border:1px solid #ccc; padding:10px; width:300px; height: 300px; margin:10px 0;">
        <input type="text" name="title" placeholder="Xəbər Başlığı" style="width:100%; height: 30px; margin-bottom:5px;">
        <input type="text" name="description" placeholder="Xəbər Mezmunu" style="width:100%; height: 60px; margin-bottom:5px;">
        <input type="text" name="image" placeholder="Foto" style="width:100%; height: 200px; margin-bottom:5px;">
        <button type="submit" style="margin-top:5px;">Əlavə Et</button>
    </div>
</form>
