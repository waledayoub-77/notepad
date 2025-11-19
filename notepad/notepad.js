function expandNote(id) {
    let modal = document.getElementById(`modal-${id}`);
    modal.style.display = "flex";
}
function closeModal(id) {
    let modal = document.getElementById(`modal-${id}`);
    modal.style.display = "none";
}

document.getElementById('search-input').addEventListener( 'keyup' , function(){
    let value=this.value
    if(value === ""){
        document.getElementById('search-form').submit()
    }
})

function confirmDelete() {
    return confirm("Are you sure you want to delete this note?");
}
