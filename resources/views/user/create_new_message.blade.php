<link href="\resources\css\app.css" rel="stylesheet" type="text/css">
<div class="login">
    <h1>Приветствуем в Helper</h1>
    <form method="post" action="{{route('create_new_message_process')}}" enctype="multipart/form-data">
        @csrf
        <input type="text" class="reason" name="reason" placeholder="Причина запроса" required="required" >
        <input type="text" class="text" name="text" placeholder="Текст запроса" required="required" >
        <select name="level">
            <option class='level' value='emergency'>Срочный</option>
            <option class='level' value='middle'>Средней важности</option>
            <option class='level' value='light'>Не срочный</option>
        </select>
        <input type="file" class="file" name="filename[]" placeholder="Password" multiple/>
        <button type="submit" id="enter" class="btn btn-primary btn-block btn-large">Let me in.</button>
        <script src="/resources/js/user/register.js"></script>
    </form>
</div>
