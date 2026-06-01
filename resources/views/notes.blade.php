<!DOCTYPE html>
<html>
<head>
    <title>AI Notes Management System</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f7fc;
        }

        .main-title{
            font-weight:700;
            color:#0d6efd;
        }

        .card{
            border:none;
            border-radius:15px;
        }

        .summary-box{
            display:none;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="main-title">
            🤖 AI Notes Management System
        </h1>

        <p class="text-muted">
            Laravel + Gemini AI + Semantic Search
        </p>
    </div>

    <!-- Create Note -->
    <div class="card shadow-lg mb-4">
        <div class="card-body p-4">

            <h3 class="mb-4">
                📝 Create Note
            </h3>

            <form id="noteForm">

                <div class="mb-3">
                    <input
                        type="text"
                        id="title"
                        class="form-control form-control-lg"
                        placeholder="Enter Note Title"
                        required
                    >
                </div>

                <div class="mb-3">
                    <textarea
                        id="content"
                        class="form-control"
                        rows="5"
                        placeholder="Enter Note Content"
                        required
                    ></textarea>
                </div>

                <button class="btn btn-primary btn-lg">
                    Save Note
                </button>

            </form>

        </div>
    </div>

    <!-- Search -->
    <div class="card shadow-lg mb-4">
        <div class="card-body">

            <h3 class="mb-3">
                🔍 AI Semantic Search
            </h3>

            <div class="input-group">

                <input
                    type="text"
                    id="search"
                    class="form-control form-control-lg"
                    placeholder="Search notes..."
                >

                <button
                    class="btn btn-primary"
                    onclick="searchButton()">
                    Search
                </button>

            </div>

        </div>
    </div>

    <!-- Notes -->
    <div id="notes"></div>

</div>

<script>

loadNotes();

/* Create Note */

document.getElementById('noteForm')
.addEventListener('submit', async function(e){

    e.preventDefault();

    await fetch('/api/notes', {
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'Accept':'application/json'
        },
        body:JSON.stringify({
            title:document.getElementById('title').value,
            content:document.getElementById('content').value
        })
    });

    this.reset();

    loadNotes();
});

/* Search with Enter Key */

document.getElementById('search')
.addEventListener('keypress', function(e){

    if(e.key === 'Enter'){

        e.preventDefault();

        searchButton();
    }

});

/* Search Button */

function searchButton(){

    let query =
        document.getElementById('search').value.trim();

    if(query.length > 0){

        searchNotes(query);

    }else{

        loadNotes();
    }
}

/* Load Notes */

async function loadNotes(){

    let response = await fetch('/api/notes');

    let data = await response.json();

    renderNotes(data.data);
}

/* Semantic Search */

async function searchNotes(query){

    let response = await fetch(
        '/api/notes/search?q=' + encodeURIComponent(query)
    );

    let data = await response.json();

    renderNotes(data.results);
}

/* Render Notes */

function renderNotes(notes){

    let html = '';

    notes.forEach(note => {

        html += `
        <div class="card shadow mb-4">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <h4 class="fw-bold">
                        ${note.title}
                    </h4>

                    <span class="badge bg-success">
                        AI Note
                    </span>

                </div>

                <p class="text-muted mt-3">
                    ${note.content}
                </p>

                ${
                    note.score !== undefined
                    ? `
                    <p class="text-primary">
                        Similarity Score:
                        <strong>${note.score}</strong>
                    </p>
                    `
                    : ''
                }

                <button
                    class="btn btn-success"
                    onclick="generateSummary(${note.id})">
                    🤖 Generate Summary
                </button>

                <div
                    id="summary-${note.id}"
                    class="alert alert-info mt-3 summary-box">
                </div>

            </div>

        </div>
        `;
    });

    document.getElementById('notes').innerHTML = html;
}

/* Generate Summary */

async function generateSummary(id){

    let response = await fetch(
        '/api/notes/' + id + '/summary'
    );

    let data = await response.json();

    let summaryBox =
        document.getElementById('summary-' + id);

    summaryBox.style.display = 'block';

    summaryBox.innerHTML = `
        <strong>🤖 AI Summary</strong>
        <hr>
        ${data.summary}
    `;
}

</script>

<footer class="text-center py-4 text-muted">
    AI Notes API Assignment • Laravel + Gemini AI
</footer>

</body>
</html>