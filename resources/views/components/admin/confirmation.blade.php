<script src="https://code.jquery.com/jquery-3.7.0.min.js"
integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
<script>
    function confirmation(ev){

       ev.preventDefault();
       var urlToRedirect=ev.currentTarget.getAttribute('href');
       swal({
           title:"Are you sure to delete this? ",
           text:"You wan't be able to revert this delete",
        //    icon: "warning",
           buttons: true,
           dangerMode: true,
       })
       .then((willCancel)=>
       {
           if(willCancel)
           {
               window.location.href=urlToRedirect;
           }
       });

    }
</script>