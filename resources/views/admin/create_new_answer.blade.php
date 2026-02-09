<link href="\resources\css\app.css" rel="stylesheet" type="text/css">
<div class="login">
    <h1>Ответ на заявку</h1>
    <form method="post" action="{{route('create_new_answer_process', ['id' => $id])}}" enctype="multipart/form-data">
        @csrf
        <input type="text" class="header" name="reason" placeholder="Заголовок ответа" required="required" >
        <input type="text" class="text" name="text" placeholder="Текст ответа" required="required" >
        <input type="file" class="file" name="filename[]" placeholder="Password" multiple/>
        <button type="submit" id="enter" class="btn btn-primary btn-block btn-large">Let me in.</button>
        <script src="/resources/js/user/register.js"></script>
    </form>
</div>
