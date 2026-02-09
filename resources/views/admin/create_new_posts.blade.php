<link href="\resources\css\app.css" rel="stylesheet" type="text/css">
<div class="login">
    <h1>Добавьте новую должность</h1>
    <form method="post" action="{{route('create_post_process')}}">
        @csrf
        <input type="text" class="log" name="name" placeholder="Название должности" required="required" >
        <button type="submit" id="enter" class="btn btn-primary btn-block btn-large">создать</button>
        <script src="/resources/js/user/auth.js"></script>
    </form>
</div>
