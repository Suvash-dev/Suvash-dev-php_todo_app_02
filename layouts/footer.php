

<footer class="footer mt-auto py-3 bg-light border-top fixed-bottom">
  <div class="container d-flex flex-wrap justify-content-between align-items-center">
    
    <div class="col-md-4 d-flex align-items-center">
      <span class="text-muted small font-monospace">5 tasks remaining</span>
    </div>

    <div class="col-md-4 d-flex justify-content-center">
      <div class="btn-group btn-group-sm" role="group" aria-label="Task filters">
        <input type="radio" class="btn-check" name="filter" id="all" checked>
        <label class="btn btn-outline-primary" for="all">All</label>

        <input type="radio" class="btn-check" name="filter" id="active">
        <label class="btn btn-outline-primary" for="active">Active</label>

        <input type="radio" class="btn-check" name="filter" id="completed">
        <label class="btn btn-outline-primary" for="completed">Done</label>
      </div>
    </div>

    <ul class="nav col-md-4 justify-content-end list-unstyled d-flex">
      <li>
        <button class="btn btn-link btn-sm text-danger text-decoration-none">
          Clear Completed
        </button>
      </li>
    </ul>

  </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
 const toast = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 2000,
  timerProgressBar: true,
  didOpen: (toast) => {
    toast.onmouseenter = Swal.stopTimer;
    toast.onmouseleave = Swal.resumeTimer;
  }
});
</script>

<?php 

if(isset($_SESSION['msg'])){ ?>

<script>
  toast.fire({
  icon: "<?= $_SESSION['msg']['type'] ?? 'success'  ?>",
  title: " <?= $_SESSION['msg']['content'] ?? 'success'  ?>"
});
</script>

<?php 

}

session_unset();

?>




</body>
</html>