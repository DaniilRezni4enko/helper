<link href="\resources\css\app.css" rel="stylesheet" type="text/css">
<div class="login">
    <h1>Добавление нового оборудования</h1>
    <form method="post" action="{{route('create_new_equipment_process')}}" enctype="multipart/form-data">
        @csrf
        <input type="text" class="name" name="name" placeholder="Название" required="required" >
        <input type="text" class="owner" name="owner" placeholder="Логин ответственного пользователя" required="required" >
        <input type="text" class="number" name="number" placeholder="Артикул" required="required" >
        <select name="type">
            @foreach($types as $i)
                <option class='level' value='{{$i['id']}}'>{{$i['category']}}</option>
            @endforeach
        </select><br>
        <select name="condition">
            <option class='level' value='emergency'>Отличное</option>
            <option class='level' value='middle'>Среднее</option>
            <option class='level' value='light'>Плохое</option>
        </select>
        <input type="file" class="file" name="filename[]" placeholder="Изображение" multiple/>
        <button type="submit" id="enter" class="btn btn-primary btn-block btn-large">Добавить</button>
    </form>
</div>
