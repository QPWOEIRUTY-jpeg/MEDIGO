  </main>

  <footer>
    <div class="barre">
      <ul>
        <li><a href="faq.html">FAQ</a></li>
        <li><a href="cgu.html">Conditions générales d'utilisation</a></li>
        <li><a href="mentions-legales.html">Mentions légales</a></li>
      </ul>
      <span>© 2026 Medigo</span>
    </div>
  </footer>
  <?php foreach ($scripts ?? [] as $script): ?>
  <script src="js/<?= $script ?>"></script>
  <?php endforeach; ?>
</body>
</html>
