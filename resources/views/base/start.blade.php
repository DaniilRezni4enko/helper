<link href="\resources\css\app.css" rel="stylesheet" type="text/css">
<div class="login">
    <h1>Приветствуем в Helper</h1>
    <form method="post" action="{{route('start_process')}}">
        @csrf
        <input type="text" name="name" placeholder="Username" required="required" />
        <input type="text" name="host" placeholder="Hostname" required="required" />
        <input type="text" name="dbname" placeholder="Database name" required="required" />
        <input type="password" name="password" placeholder="Password" required="required" />
        <button type="submit" class="btn btn-primary btn-block btn-large">Let me in.</button>
    </form>
</div>
