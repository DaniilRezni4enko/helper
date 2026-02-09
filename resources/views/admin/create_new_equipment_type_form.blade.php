<link href="\resources\css\app.css" rel="stylesheet" type="text/css">
<div class="login">
    <h1>Добавление нового типа оборудования</h1>
    <form method="post" action="{{route('create_new_equipment_type_process')}}" enctype="multipart/form-data">
        @csrf
        <input type="text" class="name" name="name" placeholder="Название новой категории" required="required">
        <button type="submit" id="enter" class="btn btn-primary btn-block btn-large">Добавить</button>
    </form>
</div>
