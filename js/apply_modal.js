
    const modal = document.getElementById("applyModal");
    const openBtn = document.getElementById("openApplyBtn");
    const cancelBtn = document.getElementById("cancelApplyBtn");


    function openModal(){
        modal.style.display="flex"; 
    }


    function closeModal(){
        modal.style.display="none";
    }

    if(openBtn){
        openBtn.addEventListener("click", openModal);
    }

    if(cancelBtn){
        cancelBtn.addEventListener("click", closeModal);
    }   

    window.onclick = function(event){
        if (event.target==modal){
            closeModal();
        }
    }