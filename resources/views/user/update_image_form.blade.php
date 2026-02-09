<link href="\resources\css\app.css" rel="stylesheet" type="text/css">
<div class="login">
    <h1>Приветствуем в Helper</h1>
    <form method="post" action="{{route('update_image_process')}}" enctype="multipart/form-data">
        @csrf
        <input type="file" class="file" name="filename[]" placeholder="Password" multiple/>
        <button type="submit" id="enter" class="btn btn-primary btn-block btn-large">Let me in.</button>
        <script src="/resources/js/user/register.js"></script>
    </form>
</div>
