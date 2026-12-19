
<!-- Main part of the body -->
<section class="hero" id="top" aria-labelledby="hero-title">
    <div class="container hero-inner">
      <div>
        <h1 id="hero-title">Every student starts as a bud.</h1>
        <p>Kopila gives you free notes, video lessons, audio explanations and academic updates, all in one place.</p>
        <form class="search" role="search" action="#" onsubmit="return false">
          <label for="q" hidden>Search learning materials</label>
          <input id="q" type="search" placeholder="Search notes, videos, past papers">
          <button class="btn" type="submit">Search</button>
        </form>
        <a class="btn" href="#lesson">Watch a free lesson</a>
      </div>
      <figure>
        <img src="images/hero.svg" alt="Illustration of a sprout with green leaves and a pink bud growing from an open book" width="400" height="260">
        <figcaption>Learning grows a little every day.</figcaption>
      </figure>
    </div>
</section>

<div class="container page">
    <main>
      <section id="courses" aria-labelledby="courses-title">
        <h2 id="courses-title" class="section-title">Featured courses</h2>
        <div class="card-grid">
          <?php foreach ($featuredCourses as $i => $course): ?>
          <article class="card<?= $i === 0 ? ' card-wide' : '' ?>">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>" width="400" height="260">
            <div class="card-body">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <div class="card-tags">
                <span class="tag"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                <span class="tag tag-alt"><?= htmlspecialchars($course["category"]["Length"]) ?></span>
              </div>
              <a href="#">View course</a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner" aria-labelledby="beginner-title">
        <h2 id="beginner-title" class="section-title">Beginner courses</h2>
        <div class="card-grid">
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>" width="400" height="260">
            <div class="card-body">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <div class="card-tags">
                <span class="tag"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                <span class="tag tag-alt"><?= htmlspecialchars($course["category"]["Length"]) ?></span>
              </div>
              <a href="#">View course</a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance" aria-labelledby="glance-title">
        <h2 id="glance-title" class="section-title">Course at a glance</h2>
        <div class="summary-grid">
          <div class="panel">
            <ul class="glance-list">
              <?php foreach ($courseSummaries as $summary): ?>
              <li><?= htmlspecialchars($summary) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div class="panel total">
            <p>Total study time: <strong><?= formatDuration($totalWeeks) ?></strong></p>
            <p class="lesson-meta">Across all <?= count($featuredCourses) ?> courses.</p>
          </div>
        </div>
      </section>

      <section id="lesson" aria-labelledby="lesson-title">
        <article class="panel">
          <header>
            <h2 id="lesson-title">Video lesson: smarter study habits</h2>
            <p class="lesson-meta">Study skills · <time datetime="PT6S">6 sec demo</time> · Updated <time datetime="2026-11-29">29 Nov 2026</time></p>
          </header>
          <figure>
            <video controls preload="metadata" poster="images/video-poster.jpg" width="640" height="360">
              <source src="media/study-skills.mp4" type="video/mp4">
              Your browser does not support the video element.
            </video>
            <figcaption>Sample lesson clip. Replace it with your own video file.</figcaption>
          </figure>
          <h3>Three steps to remember more</h3>
          <ol class="steps">
            <li>Plan short study sessions with one clear goal.</li>
            <li>Practise by answering questions without looking at notes.</li>
            <li>Review the same material after one day and one week.</li>
          </ol>
        </article>
      </section>

      <section id="audio" aria-labelledby="audio-title">
        <article class="panel">
          <h2 id="audio-title">Audio study tip</h2>
          <p>Listen while you travel or rest your eyes. Each tip takes under five minutes.</p>
          <figure>
            <audio controls preload="none">
              <source src="media/study-tip.mp3" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
            <figcaption>Audio tip: how to prepare the night before an exam.</figcaption>
          </figure>
        </article>
      </section>

      <section id="materials" aria-labelledby="materials-title">
        <h2 id="materials-title" class="section-title">Study materials</h2>
        <ul class="materials">
          <li><a href="#">Grade 8 science notes <span class="tag">PDF</span></a></li>
          <li><a href="#">Algebra practice sheets <span class="tag">PDF</span></a></li>
          <li><a href="#">Past question papers <span class="tag">PDF</span></a></li>
          <li><a href="#">Essay writing guide <span class="tag">Guide</span></a></li>
          <li><a href="#">Geography map pack <span class="tag">Images</span></a></li>
          <li><a href="#">Exam revision checklist <span class="tag">Print</span></a></li>
        </ul>
      </section>

      <section id="updates" aria-labelledby="updates-title">
        <h2 id="updates-title" class="section-title">Academic updates</h2>
        <article class="notice">
          <time datetime="2026-12-10">10<br>Dec</time>
          <div><h3>Term exams begin</h3><p>Check the revision checklist and past papers before the first paper.</p></div>
        </article>
        <article class="notice">
          <time datetime="2026-12-20">20<br>Dec</time>
          <div><h3>Scholarship applications open</h3><p>Prepare your marksheet and a short personal statement.</p></div>
        </article>
        <article class="notice">
          <time datetime="2027-01-05">05<br>Jan</time>
          <div><h3>New syllabus notes added</h3><p>Updated science and maths notes are now available to read.</p></div>
        </article>
      </section>
    </main>

    <aside class="sidebar" aria-label="Secondary information">
      <section class="panel" aria-labelledby="quick-title">
        <h2 id="quick-title">Quick links</h2>
        <ul>
          <li><a href="#materials">Download notes</a></li>
          <li><a href="#lesson">Watch lessons</a></li>
          <li><a href="#audio">Listen to tips</a></li>
          <li><a href="#updates">Exam dates</a></li>
        </ul>
      </section>
      <section class="panel" aria-labelledby="tip-title">
        <h2 id="tip-title">Tip of the day</h2>
        <p>Study for 25 minutes, then rest for 5. Short breaks help your memory.</p>
      </section>
      <section class="panel" aria-labelledby="help-title">
        <h2 id="help-title">Need help?</h2>
        <p>Can't find a topic? Send us a request and we'll add it.</p>
        <a class="btn" href="mailto:sulav1831@gmail.com">Request a topic</a>
      </section>
    </aside>
</div>