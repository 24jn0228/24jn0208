document.getElementById('showButton');{
  const dialog = document.querySelector('#myDialog');
  const okButton = document.querySelector('#myDialog .button.ok');
  const noButton = document.querySelector('#myDialog .button.no');
  const showButton = document.querySelector('#showButton');

// ダイアログを開く
  showButton.addEventListener('click', function () {
    dialog.showModal();
  });
  okButton.addEventListener('click', function () {
    dialog.close();
  });
  noButton.addEventListener('click', function () {
    dialog.close();
  });
  dialog.addEventListener('click', function (event) {
    if (!event.target.closest('#myDialog .inner')) {
      dialog.close();
    }
  });
}

