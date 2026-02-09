<link href="\resources\css\app.css" rel="stylesheet" type="text/css">
<div class="login">
    <h1>Приветствуем в Helper</h1>
    <form method="post" action="{{route('register_process')}}">
        @csrf
        <input type="text" class="log" name="login" placeholder="Login" required="required" >
        <input type="text" class="name" name="name" placeholder="Name" required="required" >
        <input type="text" class="surname" name="surname" placeholder="Surname" required="required" >
        <input type="text" class="patronymic" name="patronymic" placeholder="patronymic" required="required" >
        <input type="text" class="email" name="email" placeholder="Email" required="required" >
        <input type="password" class="pass" name="password" placeholder="Password" required="required" />
        <select name="post">
            @foreach($all_posts as $post)
                <option class="post" value={{$post['id']}}>{{$post['post']}}</option>
            @endforeach
        </select>
        <button type="submit" id="enter" class="btn btn-primary btn-block btn-large">Let me in.</button>
        <script src="/resources/js/user/register.js"></script>
    </form>
</div>
