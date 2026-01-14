
<footer class="footer text-center py-3">
  <div class="text-muted">© {{ date('Y') }} Smart Greenhouse • Teknologi Informasi Politeknik Negeri Ketapang</div>

  <div class="sg-footer-logos mt-3">
    <img src="{{ asset('assets/images/logos/logo1.png') }}" alt="Logo 1">
    <img src="{{ asset('assets/images/logos/logo2.png') }}" alt="Logo 2">
    <img src="{{ asset('assets/images/logos/logo3.png') }}" alt="Logo 3">
  </div>
</footer>

<style>
  .sg-footer-logos{
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
  }

  .sg-footer-logos img{
    height: 28px;
    width: auto;
    max-width: 100%;
    opacity: .95;
    transition: transform .2s ease, opacity .2s ease;
  }

  .sg-footer-logos img:hover{
    transform: translateY(-2px);
    opacity: 1;
  }

  @media (max-width: 576px){
    .sg-footer-logos img{
      height: 24px;
    }
  }
</style>
