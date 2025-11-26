document.getElementById('input_btn').addEventListener('click', function() {
  var result = window.confirm('この内容で登録しますか？');
  if(result){
    alert("落とし物を捜索中として登録しました");
    location.href='index.php';
  }
})

