@if($portfolio->show_contact_form)
  <form action="{{ route('portfolio.contact', $user->username) }}" method="POST" class="row g-3">
    @csrf
    <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;" aria-hidden="true">
    @if(session('contact_success'))
      <div class="col-12"><div class="alert alert-success mb-0">{{ session('contact_success') }}</div></div>
    @endif
    @if($errors->any())
      <div class="col-12">
        <div class="alert alert-danger mb-0">
          @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
      </div>
    @endif
    <div class="col-md-6">
      <input type="text" name="name" class="form-control" placeholder="Your Name" required>
    </div>
    <div class="col-md-6">
      <input type="email" name="email" class="form-control" placeholder="Your Email" required>
    </div>
    <div class="col-12">
      <input type="text" name="subject" class="form-control" placeholder="Subject" required>
    </div>
    <div class="col-12">
      <textarea name="message" rows="4" class="form-control" placeholder="Your Message" required></textarea>
    </div>
    <div class="col-12">
      <button type="submit" class="btn px-4 py-2 text-white" style="background: {{ $accent ?? ($portfolio->primary_color ?: '#2563eb') }};">Send Message</button>
    </div>
  </form>
@endif
