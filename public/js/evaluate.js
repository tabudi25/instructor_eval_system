function submitEval(event) {
    event.preventDefault();
    if (typeof AppNotify !== 'undefined') {
        AppNotify.success('Thank you for submitting your evaluation!');
    } else if (typeof Swal !== 'undefined') {
        Swal.fire({ icon: 'success', title: 'Thank you', text: 'Thank you for submitting your evaluation!', confirmButtonColor: '#800020' });
    }
}


