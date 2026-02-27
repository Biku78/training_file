<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 02</title>

</head>

<body>
    <form action="{{route('submit')}}" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
        @csrf
        <div>
            <label for="title">Title:</label>
            <input type="text" name="title" id="title" placeholder="Enter your title" onkeyup="validateTitle()">
            <span id="titleError" class="error"></span>
        </div>

        <table id="fileTable" border="1">
            <thead>
                <tr>
                    <th>File Upload</th>
                    <th>Action</th>

                </tr>
            </thead>
            <tbody >
                <tr>
                                        
                    <td>
                        <input type="text" name="" id="" placeholder="Enter Your Name">
                        <input type="number" name="" id="" placeholder="Enter Your Age">
                        <input type="file" name="file[]" multiple onchange="validateFile(this)">
                        <span class="fileError error"></span>

                    </td>
                    <td>
                        <button type="button" onclick="removeRow(this)">Remove</button>
                    </td>
                </tr>
            </tbody>
        </table>
        <button type="button" id="addFile" onclick="addrow()">Add File</button>
        <button type="submit" class="submit-btn">Submit</button>
    </form>
    <h2>Uploaded Files:</h2>
    <table border='2'>
        <thead>
            <tr>
                <th>Title:</th>
                <th>Files:</th>
                <th>Action:</th>

            </tr>

        </thead>
        <tbody>
            @foreach($titles as $title)
            <tr>
                <td>{{ $title->title }}</td>
                <td>
                    @foreach($title->files as $file)
                    <img src="{{ asset('storage/' . $file->file_path) }}" width="100" alt="Uploaded Image">
                    @endforeach
                </td>
                <td>
                    <button><a href="{{ route('view', $title->id) }}">View</a></button>
                    <button><a href="{{ route('edit', $title->id) }}">Edit</a></button>
                    <button><a href="{{route('destroy',$title->id)}}">Delete</a></button>
                </td>
            </tr>
            @endforeach



        </tbody>

    </table>
    <script>
        function validateTitle() {
            var titleInput = document.getElementById("title").value.trim();
            var titleError = document.getElementById("titleError");

            if (!titleInput) {
                titleError.innerText = "This field is required";
                return false;
            }

            if (titleInput.length < 2) {
                titleError.innerText = "Title must be at least 2 characters long";
                return false;
            } else {
                titleError.innerText = "";
                return true;
            }
        }

        function validateFile(input) {
            let file = input.files[0];
            let fileError = input.nextElementSibling;
            let allowedExtensions = ["pdf", "png", "jpg"];

            if (!file) {
                fileError.innerText = "This field is required";
                return false;
            }

            let fileName = file.name;
            let fileSize = file.size / 1024 / 1024;
            let fileExtension = fileName.split('.').pop().toLowerCase();

            if (!allowedExtensions.includes(fileExtension)) {
                fileError.innerText = "File type not allowed.";
                input.value = "";
                return false;
            } else if (fileSize > 2) {
                fileError.innerText = "File size too large ";
                input.value = "";
                return false;
            } else {
                fileError.innerText = "";
                return true;
            }
        }

        function validateForm() {
            let isTitleValid = validateTitle();
            let fileInputs = document.querySelectorAll("input[type='file']");
            let allFilesValid = true;

            fileInputs.forEach(input => {
                if (!validateFile(input)) {
                    allFilesValid = false;
                }
            });

            return isTitleValid && allFilesValid;
        }

        function addrow() {
            const fileInputs = document.querySelectorAll("input[type='file']");
                for (let input of fileInputs) {
                    if (!validateFile(input)) {
                             return ; 
                        }
                }
            const table = document.getElementById("fileTable").getElementsByTagName("tbody")[0];
            const newRow = document.createElement("tr");

            newRow.innerHTML = `
            <td>
                <input type="file" name="file[]" onchange="validateFile(this)">
                <span class="fileError error"></span>
            </td>
            <td>
                <button type="button" onclick="removeRow(this)">Remove</button>
            </td>
        `;

            table.appendChild(newRow);
        }
        
    function removeRow(button) {
            const row = button.closest("tr");
            const tableBody = document.querySelector("#fileTable tbody");

            if (tableBody.rows.length > 1) {
                row.remove();
            } else {
                alert("You cannot delete the last row.");
            }
        }
    </script>


</body>

</html>