<section id="contact" class="py-5 bg-dark text-white">
  <div class="container">
    <h2 class="text-center mb-4 text-danger">Contact Us</h2>
    
    <form action="save_contact.php" method="POST">
      <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" id="name" name="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="message" class="form-label">Message</label>
        <textarea id="message" name="message" class="form-control" rows="4" required></textarea>
      </div>

      <button type="submit" class="btn btn-danger w-100">Send</button>
    </form>
  </div>
</section>
