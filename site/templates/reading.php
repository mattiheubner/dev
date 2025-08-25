<?php snippet('header') ?>

<div class="reading-page">
  <div class="reading-header">
    <h1><?php echo $page->title()->html() ?></h1>
    
    <?php if($page->intro()->isNotEmpty()): ?>
      <p class="reading-intro"><?php echo $page->intro()->html() ?></p>
    <?php endif ?>
    
    <?php 
    $books = $page->children()->listed();
    $totalBooks = $books->count();
    $readBooks = 0; // $books->filterBy('status', 'read')->count();
    $currentlyReading = 0; // $books->filterBy('status', 'reading')->count();
    $wantToRead = 0; // $books->filterBy('status', 'want-to-read')->count();
    ?>
    
    <div class="reading-stats">
      <div class="stat">
        <span class="stat-number"><?php echo $totalBooks ?></span>
        <span class="stat-label">Total Books</span>
      </div>
      <div class="stat">
        <span class="stat-number"><?php echo $readBooks ?></span>
        <span class="stat-label">Read</span>
      </div>
      <div class="stat">
        <span class="stat-number"><?php echo $currentlyReading ?></span>
        <span class="stat-label">Reading</span>
      </div>
      <div class="stat">
        <span class="stat-number"><?php echo $wantToRead ?></span>
        <span class="stat-label">Want to Read</span>
      </div>
    </div>
  </div>

  <section class="library-section">
    <!-- Filter buttons -->
    <div class="library-filters">
      <button class="filter-btn active" data-filter="all">All Books</button>
      <button class="filter-btn" data-filter="read">Read</button>
      <button class="filter-btn" data-filter="reading">Currently Reading</button>
      <button class="filter-btn" data-filter="want-to-read">Want to Read</button>
    </div>

    <!-- Books table -->
    <div class="books-table-container">
      <table class="books-table">
        <thead>
          <tr>
            <th class="col-title">Book & Author</th>
            <th class="col-year-read">Read</th>
            <th class="col-rating">Rating</th>
            <th class="col-tags">Tags</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($books->sortBy('date_read', 'desc', 'title', 'asc') as $book): ?>
            <tr class="book-row" data-status="read">
              <td class="col-title">
                <div class="book-title-author">
                  <div class="book-title-link">
                    <a href="<?php echo $book->url() ?>" class="book-link">
                      <?php echo $book->title()->html() ?>
                    </a>
                  </div>
                  <div class="book-author-sub">
                    by <?php echo $book->author()->html() ?>
                  </div>
                </div>
              </td>
              <td class="col-year-read">
                <?php if($book->date_read()->isNotEmpty()): ?>
                  <?php echo date('Y', strtotime($book->date_read()->value())) ?>
                <?php else: ?>
                  <span class="text-muted">—</span>
                <?php endif ?>
              </td>
              <td class="col-rating">
                <?php 
                $rating = $book->rating()->value();
                if($rating && $rating > 0): 
                ?>
                  <div class="star-rating">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                      <?php if($i <= $rating): ?>
                        ★
                      <?php else: ?>
                        ☆
                      <?php endif ?>
                    <?php endfor ?>
                  </div>
                <?php else: ?>
                  <span class="text-muted">—</span>
                <?php endif ?>
              </td>
              <td class="col-tags">
                <?php if($book->genres()->isNotEmpty()): ?>
                  <div class="book-tags">
                    <?php foreach($book->genres()->split(',') as $tag): ?>
                      <span class="book-tag"><?php echo trim($tag) ?></span>
                    <?php endforeach ?>
                  </div>
                <?php else: ?>
                  <span class="text-muted">—</span>
                <?php endif ?>
              </td>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>
    
    <?php if($totalBooks === 0): ?>
      <div class="empty-library">
        <p>No books in the library yet. Start adding some books!</p>
      </div>
    <?php endif ?>
  </section>
</div>

<script>
// Simple filter functionality
document.addEventListener('DOMContentLoaded', function() {
  const filterButtons = document.querySelectorAll('.filter-btn');
  const bookRows = document.querySelectorAll('.book-row');
  
  filterButtons.forEach(button => {
    button.addEventListener('click', function() {
      const filter = this.dataset.filter;
      
      // Update active button
      filterButtons.forEach(btn => btn.classList.remove('active'));
      this.classList.add('active');
      
      // Filter rows
      bookRows.forEach(row => {
        if(filter === 'all' || row.dataset.status === filter) {
          row.style.display = 'table-row';
        } else {
          row.style.display = 'none';
        }
      });
    });
  });
});
</script>

<?php snippet('footer') ?>