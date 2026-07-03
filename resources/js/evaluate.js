function submitEval(event) {
    event.preventDefault();
    if (typeof AppNotify !== 'undefined') {
        AppNotify.success('Evaluation submitted successfully!');
    } else if (typeof Swal !== 'undefined') {
        Swal.fire({ icon: 'success', title: 'Success', text: 'Evaluation submitted successfully!', confirmButtonColor: '#800020' });
    }
}
