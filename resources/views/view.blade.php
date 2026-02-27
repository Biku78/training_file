<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View </title>

</head>

<body>

    <div class="container">
        <h1>View Title</h1>
        <p class="title">Title: {{ $title->title }}</p>

        <h2>Uploaded Files:</h2>
        <div class="image-container">
            @foreach ($title->files as $file)

            <img src="{{ asset('storage/' . $file->file_path) }}" alt="Uploaded Image" height="auto" width="100%">

            @endforeach
        </div>

        <button type="button"><a href="{{ route('index') }}" class="back-btn">Back</a></button>
    </div>

</body>

</html>