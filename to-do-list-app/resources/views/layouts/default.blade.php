<!doctype html>
<html lang="en" class="h-100">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield("title","To Do App")</title>
    <link href="{{asset('assets/css/bootstrap.min.css')}}" rel="stylesheet">
    @yield("style")
  </head>
  <body>
      @include("include.header")
      @yield("content")
      @include("include.footer")
    <script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
  </body>
</html>