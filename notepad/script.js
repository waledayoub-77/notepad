let newTitle = document.getElementById('new-note-title')
let newContent = document.getElementById('new-note-content')
let editBtn = document.getElementById('add-note-btn')
let backBtn = document.getElementById('back-button')
let notes
let w
let create = true
backBtn.style.display = 'none'
if (localStorage.notes != null) {
    notes = JSON.parse(localStorage.notes)
}
else {
    notes = []
}
function createNote() {
    backBtn.style.display = 'none'
    let newNote = { title: newTitle.value, content: newContent.value }
    if (newTitle.value == "" || newContent.value == "") {
        return
    }
    if (create == true) {
        notes.push(newNote)
    }
    else {
        notes[w] = newNote
        create == true
        editBtn.innerHTML = 'Create'
    }
    localStorage.setItem('notes', JSON.stringify(notes))
    newTitle.value = ''
    newContent.value = ''
    showNote()
}
function showNote() {
    let ulHTMLTag = document.getElementById('notes-list');
    ulHTMLTag.innerHTML = '';
    for (let i = 0; i < notes.length; i++) {
        if (!notes[i]) continue;
        ulHTMLTag.innerHTML += `
        <li class="note-item">
            <h3 class="note-title">${notes[i].title}</h3>
            <button class="show-btn" onclick="expandNote(${i})">Show Content</button>

            <div id="modal-${i}" class="modal">
                <div class="modal-content">
                    <span class="close" onclick="closeModal(${i})">&times;</span>
                    <p>${notes[i].content}</p>
                </div>
            </div>

            <div class="buttons">
                <button class="edit-btn" onclick="editNote(${i})">Edit</button>
                <button class="delete-btn" onclick="deleteNote(${i})">Delete</button>
            </div>
        </li>`
    }
}
function expandNote(i) {
    let modal = document.getElementById(`modal-${i}`);
    modal.style.display = "flex";
}
function closeModal(i) {
    let modal = document.getElementById(`modal-${i}`);
    modal.style.display = "none";
}
showNote()
function deleteNote(i) {
    const confirmDelete = confirm("Are you sure you want to delete this note?");
if (confirmDelete==false) {
        return;
    }
    else{
    notes.splice(i, 1)
    localStorage.notes = JSON.stringify(notes)
    searchNotes()
}
}
function editNote(i) {
    backBtn.style.display = 'block'
    create = false
    newTitle.value = notes[i].title
    newContent.value = notes[i].content
    editBtn.innerHTML = "update note"
    w = i
    scroll({
        top: 0,
        behavior: "smooth"
    })
}
function searchNotes() {
    const search = document.getElementById("search-input").value.toLowerCase()
    console.log(search);
    let ulHTMLTag = document.getElementById('notes-list')
    ulHTMLTag.innerHTML = ''
    for (let i = 0; i < notes.length; i++) {
        if (!notes[i]) {
            continue
        }
        if (notes[i].title.toLowerCase().includes(search)) {
            ulHTMLTag.innerHTML += `
            <li class="note-item">
                <h3 id="note-title">${notes[i].title}</h3>
                <button class="show-btn" onclick="expandNote(${i})">Show Content</button>

                <div id="modal-${i}" class="modal">
                <div class="modal-content">
                    <span class="close" onclick="closeModal(${i})">&times;</span>
                    <p>${notes[i].content}</p>
                </div>
            </div>

            <div class="buttons">
                <button class="edit-btn" onclick="editNote(${i})">Edit</button>
                <button class="delete-btn" onclick="deleteNote(${i})">Delete</button>
            </div>
        </li>`
        }
    }
}
async function aaa(params) {
    fetch("http://127.0.0.1/notepad/notepad.php", {
    method: "POST",
    body: {
        tile: "",
        content: "",
    }
});
}
