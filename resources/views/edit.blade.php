<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
</head>
<body>
    <form action="{{route('update',$title->id)}}" method="post" enctype="multipart/form-data">
        @csrf
        <div>
            <label for="title">Title:</label>
            <input type="text"name="title" id="title"value="{{ $title->title}}" required>
            
        </div>
        <h2>old file</h2>
        <ul id="fileList">
            @foreach($title->files as $file)
            <li id="file-{{ $file->id }}">
            <img src="{{ asset('storage/' . $file->file_path) }}" width="100" alt="Uploaded Image">
            <!-- <button type="button"><a href="{{ route('delete', $file->id) }}" target="_blank">Remove</a></button> -->
             <!-- <input type="checkbox" name="delete_files[]" value="{{ $file->id }}"> Delete -->
             <button type="button" onclick="return confirm('Are you sure?') && removeFile('{{$file->id}}',this)">Remove</button>
            </li>
            @endforeach
            </ul>
            <input type="hidden" name="delete_files" id="delete_files" value="">

        <h3>New File</h3>
        <table id="fileTable" border="1">
        <thead>
            <tr>
                <th>Files:</th>
                <th>Action:</th>

            </tr>

        </thead>
            
            <tbody>
                <tr>
                    <td>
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
        <button type="submit">Update</button>
        <button type="submit"><a href="{{route('index')}}">Back</a></button>

        <!-- <form action="{{ route('delete', $title->id) }}" method="post" >
            @csrf
            @method('DELETE')
            <button type="submit" class="danger" 
                    onclick="return confirm('Are you sure you want to delete title as well as files?')">
                Delete 
            </button>
        </form> -->

    </form>
    <script>
        function addrow() {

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
        function removeFile(fileId){
            let removedFiles=[];
            document.getElementById(`file-${fileId}`).style.display="none";
            removedFiles.push(fileId);
            document.getElementById("delete_files").value=removedFiles.join(',');

        }
        
    </script>
    
</body>
</html>
