
function showSection(sectionID){
    const sections = document.querySelectorAll('.content');
    const homeSection = document.getElementById('home');
    sections.forEach(section => {
        section.style.display = 'none';
    });

    if(homeSection){
        homeSection.style.display = 'none';
    }

    const activeSection = document.getElementById(sectionID);
    if(activeSection){
        activeSection.style.display = 'block';
    }
}

window.onload = function() {
    const urlParams = new URLSearchParams(window.location.search);
    const section = urlParams.get('section');
    const status = urlParams.get('status');
    const toast = document.getElementById('success-toast');

    if(section){
        showSection(section);
    } else {
        showSection('home');
    }

    if (status && toast) {

        if (status === 'success') {
            toast.textContent = "Student Added Successfully!";
        } 
        else if (status === 'updated') {
            toast.textContent = "Student Updated Successfully!";
        } 
        else if (status === 'deleted') {
            toast.textContent = "Student Deleted Successfully!";
        }

        toast.classList.remove('toast-hidden');

        setTimeout(() => {
            toast.style.opacity = '0';

            setTimeout(() => {
                toast.classList.add('toast-hidden');
                toast.style.opacity = '1';
            }, 500);

        }, 3000);
        window.history.replaceState({}, document.title, window.location.pathname);
    }
}