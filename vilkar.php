<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funksjoner.php';

$tillatteSprak = ['no', 'en'];
$sprak = tekst($_GET, 'sprak');
if (!in_array($sprak, $tillatteSprak, true)) {
    $sprak = 'no';
}

$sidetittel = $sprak === 'en' ? 'Terms of Service | SpillKrasj' : 'Vilkår for bruk | SpillKrasj';

$tekster = [
    'no' => [
        'tittel'    => 'Vilkår for bruk',
        'gjelder'   => 'Gjelder fra 23. september 2026',
        'intro'     => 'Disse vilkårene gjelder når du oppretter konto, sender inn saker og laster opp filer til SpillKrasj. Les dem før du bruker tjenesten. Ved å opprette en konto godtar du vilkårene.',
        'innhold'   => 'Innhold',
        'sprakValg' => 'Språk',
        'bytt'      => 'Bytt',
        'seksjoner' => [
            [
                'id' => 'om-oss',
                'tittel' => 'Om SpillKrasj',
                'avsnitt' => [
                    'SpillKrasj er en uavhengig støttetjeneste som hjelper spillere med å finne årsaken til krasj, frysninger og feilmeldinger i dataspill.',
                    'Vi er ikke tilknyttet, sponset av eller godkjent av noen spillutgiver, spillutvikler, plattform eller maskinvareprodusent. Navn på spill og selskaper brukes kun for å identifisere hvilket spill en sak gjelder. Alle varemerker tilhører sine respektive eiere.',
                ],
            ],
            [
                'id' => 'konto',
                'tittel' => 'Konto',
                'avsnitt' => [
                    'Du må være minst 13 år for å opprette konto. Er du under 18, bør en foresatt kjenne til at du bruker tjenesten.',
                ],
                'punkter' => [
                    'Du er ansvarlig for å holde passordet ditt hemmelig og for aktivitet som skjer på kontoen din.',
                    'Opplysningene du oppgir skal være riktige. Du kan endre dem under Profil.',
                    'En konto per person. Kontoer kan ikke overdras.',
                ],
            ],
            [
                'id' => 'krasjfiler',
                'tittel' => 'Krasjfiler (.dmp) og andre vedlegg',
                'avsnitt' => [
                    'En krasjfil er et øyeblikksbilde av minnet på maskinen din i det øyeblikket spillet krasjet. Den kan derfor inneholde mer enn informasjon om spillet.',
                ],
                'merknad' => [
                    'kode'   => 'SpillKrasj.dmp',
                    'tittel' => 'Dette kan ligge i en krasjfil',
                    'tekst'  => 'Brukernavn og filstier, innhold fra andre åpne programmer, nettleserdata, IP-adresser og i sjeldne tilfeller passord eller innloggingsnøkler. Last helst opp en minidump (små .dmp-filer fra Windows) fremfor en full minnedump.',
                ],
                'punkter' => [
                    'Du laster bare opp filer fra din egen maskin, og bare filer du har rett til å dele.',
                    'Vedlegg lagres utenfor den offentlige delen av nettstedet, under et tilfeldig filnavn.',
                    'Kun supportmedarbeideren som er tildelt saken din, og administratorer, kan åpne vedleggene. Hver nedlasting logges.',
                    'Vi bruker filene utelukkende til å behandle saken din. De selges aldri, og deles ikke med spillutgivere eller andre uten ditt uttrykkelige samtykke.',
                    'Vedlegg slettes automatisk 90 dager etter at saken er lukket. Du kan be om sletting tidligere.',
                    'Tillatte filtyper og maksimal størrelse vises i opplastingsskjemaet. Filer som ikke oppfyller kravene avvises.',
                ],
            ],
            [
                'id' => 'personvern',
                'tittel' => 'Personvern',
                'avsnitt' => [
                    'Vi behandler personopplysninger i tråd med personopplysningsloven og personvernforordningen (GDPR). Grunnlaget for behandlingen er at den er nødvendig for å levere tjenesten du har bedt om.',
                    'Du har rett til innsyn i opplysningene vi har om deg, og til å kreve retting eller sletting. Du kan også klage til Datatilsynet hvis du mener vi behandler opplysningene dine i strid med regelverket.',
                ],
            ],
            [
                'id' => 'uavhengighet',
                'tittel' => 'Uavhengighet og forholdet til spillutgivere',
                'avsnitt' => [
                    'Fordi vi er uavhengige, er rådene våre basert på egen analyse og ikke på informasjon fra utgiverne. Vi kan ikke love at et problem lar seg løse.',
                ],
                'punkter' => [
                    'Vi gir ikke offisiell støtte på vegne av noen utgiver, og kan ikke behandle kjøp, refusjoner, utestengelser eller kontoer hos utgiver eller plattform.',
                    'Vi distribuerer, endrer eller omgår aldri spillfiler, kopibeskyttelse eller antijuksesystemer, og hjelper ikke andre med det.',
                    'Vi bruker ikke logoer eller annet grafisk materiale som tilhører utgivere.',
                    'Følger du et råd fra oss, for eksempel om å oppdatere drivere eller endre innstillinger, gjør du det på eget ansvar. Ta sikkerhetskopi av lagrede spill først.',
                ],
            ],
            [
                'id' => 'akseptabel-bruk',
                'tittel' => 'Akseptabel bruk',
                'avsnitt' => [
                    'Du kan ikke bruke SpillKrasj til å:',
                ],
                'punkter' => [
                    'laste opp skadelig programvare eller filer som er laget for å angripe tjenesten',
                    'laste opp andres personopplysninger eller filer du ikke har rett til å dele',
                    'be om hjelp til juks, piratkopiering eller omgåelse av beskyttelse',
                    'trakassere supportmedarbeidere eller andre brukere',
                    'forsøke å få tilgang til andres saker, vedlegg eller kontoer',
                ],
            ],
            [
                'id' => 'ansvar',
                'tittel' => 'Ansvarsbegrensning',
                'avsnitt' => [
                    'Tjenesten leveres som den er. Vi gjør vårt beste for at den er tilgjengelig og at rådene er riktige, men gir ingen garanti for det.',
                    'SpillKrasj er ikke ansvarlig for tap av data, lagrede spill eller maskinvareskade som følge av at du har fulgt råd fra oss, eller for handlinger en spillutgiver eller plattform gjør mot kontoen din.',
                    'Laster du opp innhold som krenker andres rettigheter, er du selv ansvarlig for krav som følger av det.',
                    'Ingenting i disse vilkårene begrenser rettigheter du har etter ufravikelig lov, for eksempel som forbruker.',
                ],
            ],
            [
                'id' => 'oppsigelse',
                'tittel' => 'Avslutning av konto',
                'avsnitt' => [
                    'Du kan slette kontoen din når som helst under Profil. Saker og vedlegg slettes da etter reglene over.',
                    'Vi kan stenge kontoer som bryter disse vilkårene. Ved alvorlige brudd kan det skje uten forvarsel.',
                ],
            ],
            [
                'id' => 'endringer',
                'tittel' => 'Endringer i vilkårene',
                'avsnitt' => [
                    'Vi kan endre vilkårene. Ved vesentlige endringer varsler vi deg på e-post minst 14 dager før de trer i kraft.',
                ],
            ],
            [
                'id' => 'lovvalg',
                'tittel' => 'Lovvalg og tvister',
                'avsnitt' => [
                    'Vilkårene reguleres av norsk rett. Vi forsøker alltid å løse uenigheter i minnelighet først. Som forbruker kan du også ta kontakt med Forbrukerrådet. Verneting er Agder tingrett.',
                ],
            ],
            [
                'id' => 'kontakt',
                'tittel' => 'Kontakt',
                'avsnitt' => [
                    'Spørsmål om vilkårene eller personvern kan sendes til personvern@spillkrasj.no.',
                ],
            ],
        ],
    ],

    'en' => [
        'tittel'    => 'Terms of Service',
        'gjelder'   => 'Effective September 23, 2026',
        'intro'     => 'These terms apply when you create an account, submit tickets and upload files to SpillKrasj. Please read them before using the service. By creating an account, you accept these terms.',
        'innhold'   => 'Contents',
        'sprakValg' => 'Language',
        'bytt'      => 'Change',
        'seksjoner' => [
            [
                'id' => 'om-oss',
                'tittel' => 'About SpillKrasj',
                'avsnitt' => [
                    'SpillKrasj is an independent support service that helps players find the cause of crashes, freezes and error messages in video games.',
                    'We are not affiliated with, sponsored by or endorsed by any game publisher, developer, platform or hardware manufacturer. Names of games and companies are used only to identify which game a ticket concerns. All trademarks belong to their respective owners.',
                ],
            ],
            [
                'id' => 'konto',
                'tittel' => 'Your account',
                'avsnitt' => [
                    'You must be at least 13 years old to create an account. If you are under 18, a parent or guardian should know that you use the service.',
                ],
                'punkter' => [
                    'You are responsible for keeping your password secret and for activity on your account.',
                    'The information you provide must be accurate. You can update it under Profile.',
                    'One account per person. Accounts cannot be transferred.',
                ],
            ],
            [
                'id' => 'krasjfiler',
                'tittel' => 'Crash dumps (.dmp) and other attachments',
                'avsnitt' => [
                    'A crash dump is a snapshot of your computer\'s memory at the moment the game crashed. It can therefore contain more than information about the game.',
                ],
                'merknad' => [
                    'kode'   => 'SpillKrasj.dmp',
                    'tittel' => 'What a crash dump may contain',
                    'tekst'  => 'Usernames and file paths, content from other open programs, browser data, IP addresses and, in rare cases, passwords or login tokens. Upload a minidump (small .dmp files from Windows) rather than a full memory dump whenever possible.',
                ],
                'punkter' => [
                    'Only upload files from your own computer, and only files you have the right to share.',
                    'Attachments are stored outside the public part of the website, under a random file name.',
                    'Only the support agent assigned to your ticket, and administrators, can open attachments. Every download is logged.',
                    'We use your files solely to handle your ticket. They are never sold, and never shared with game publishers or anyone else without your explicit consent.',
                    'Attachments are deleted automatically 90 days after a ticket is closed. You can request earlier deletion.',
                    'Allowed file types and the maximum size are shown in the upload form. Files that do not meet the requirements are rejected.',
                ],
            ],
            [
                'id' => 'personvern',
                'tittel' => 'Privacy',
                'avsnitt' => [
                    'We process personal data in accordance with the Norwegian Personal Data Act and the General Data Protection Regulation (GDPR). Processing is based on it being necessary to provide the service you have requested.',
                    'You have the right to access the data we hold about you and to have it corrected or deleted. You may also lodge a complaint with the Norwegian Data Protection Authority (Datatilsynet).',
                ],
            ],
            [
                'id' => 'uavhengighet',
                'tittel' => 'Independence and game publishers',
                'avsnitt' => [
                    'Because we are independent, our advice is based on our own analysis, not on information from publishers. We cannot promise that every problem can be solved.',
                ],
                'punkter' => [
                    'We do not provide official support on behalf of any publisher, and cannot handle purchases, refunds, bans or accounts with a publisher or platform.',
                    'We never distribute, modify or circumvent game files, copy protection or anti-cheat systems, and do not help others do so.',
                    'We do not use logos or other artwork belonging to publishers.',
                    'If you follow our advice, such as updating drivers or changing settings, you do so at your own risk. Back up your saved games first.',
                ],
            ],
            [
                'id' => 'akseptabel-bruk',
                'tittel' => 'Acceptable use',
                'avsnitt' => [
                    'You may not use SpillKrasj to:',
                ],
                'punkter' => [
                    'upload malware or files designed to attack the service',
                    'upload other people\'s personal data or files you have no right to share',
                    'ask for help with cheating, piracy or bypassing protection',
                    'harass support agents or other users',
                    'attempt to access other users\' tickets, attachments or accounts',
                ],
            ],
            [
                'id' => 'ansvar',
                'tittel' => 'Limitation of liability',
                'avsnitt' => [
                    'The service is provided as is. We do our best to keep it available and our advice accurate, but make no guarantee of either.',
                    'SpillKrasj is not liable for loss of data, saved games or hardware damage resulting from following our advice, or for actions a game publisher or platform takes against your account.',
                    'If you upload content that infringes the rights of others, you are responsible for any claims that result.',
                    'Nothing in these terms limits rights you have under mandatory law, for example as a consumer.',
                ],
            ],
            [
                'id' => 'oppsigelse',
                'tittel' => 'Closing your account',
                'avsnitt' => [
                    'You can delete your account at any time under Profile. Tickets and attachments are then deleted according to the rules above.',
                    'We may close accounts that break these terms. For serious violations, this may happen without notice.',
                ],
            ],
            [
                'id' => 'endringer',
                'tittel' => 'Changes to these terms',
                'avsnitt' => [
                    'We may change these terms. For material changes, we will notify you by email at least 14 days before they take effect.',
                ],
            ],
            [
                'id' => 'lovvalg',
                'tittel' => 'Governing law and disputes',
                'avsnitt' => [
                    'These terms are governed by Norwegian law. We always try to resolve disagreements amicably first. As a consumer, you may also contact the Norwegian Consumer Council (Forbrukerrådet). The agreed venue is Agder District Court.',
                ],
            ],
            [
                'id' => 'kontakt',
                'tittel' => 'Contact',
                'avsnitt' => [
                    'Questions about these terms or privacy can be sent to personvern@spillkrasj.no.',
                ],
            ],
        ],
    ],
];

$t = $tekster[$sprak];

require __DIR__ . '/includes/header.php';
?>

<div lang="<?= escape($sprak) ?>">

  <!-- Toppfelt: tittel, dato og språkvalg -->
  <section class="-mx-6 -mt-6 mb-10 bg-ink border-t border-white/10 px-6 py-10">
    <div class="mx-auto max-w-5xl flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
      <div>
        <h1 class="text-4xl font-bold text-white"><?= escape($t['tittel']) ?></h1>
        <p class="mt-2 text-sm text-white/60"><?= escape($t['gjelder']) ?></p>
      </div>

      <form method="get" action="vilkar.php" class="flex items-center gap-3">
        <label for="sprak" class="text-sm text-white/80"><?= escape($t['sprakValg']) ?></label>
        <select id="sprak" name="sprak" onchange="this.form.submit()"
                class="rounded border border-white/20 bg-white/10 px-3 py-2 text-sm text-white
                       focus:outline-none focus:ring-2 focus:ring-krasj">
          <option value="no" class="text-ink" <?= $sprak === 'no' ? 'selected' : '' ?>>Norsk</option>
          <option value="en" class="text-ink" <?= $sprak === 'en' ? 'selected' : '' ?>>English</option>
        </select>
        <noscript>
          <button type="submit" class="rounded bg-krasj px-3 py-2 text-sm font-semibold text-white">
            <?= escape($t['bytt']) ?>
          </button>
        </noscript>
      </form>
    </div>
  </section>

  <div class="mx-auto max-w-5xl lg:grid lg:grid-cols-[14rem_1fr] lg:gap-12">

  <nav aria-label="<?= escape($t['innhold']) ?>" class="mb-10 lg:mb-0">
      <div class="lg:sticky lg:top-6">
        <h2 class="mb-3 text-sm font-semibold text-ink/60"><?= escape($t['innhold']) ?></h2>
        <ol class="space-y-2 border-l-2 border-ink/10 text-sm">
          <?php foreach ($t['seksjoner'] as $nr => $seksjon): ?>
            <li>
              <a href="#<?= escape($seksjon['id']) ?>"
                 class="-ml-0.5 block border-l-2 border-transparent pl-3 text-ink/70
                        hover:border-krasj hover:text-ink focus:outline-none focus-visible:border-krasj focus-visible:text-ink">
                <?= $nr + 1 ?>. <?= escape($seksjon['tittel']) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
    </nav>

    <article class="max-w-prose text-ink">
      <p class="mb-10 text-lg leading-relaxed"><?= escape($t['intro']) ?></p>

      <?php foreach ($t['seksjoner'] as $nr => $seksjon): ?>
        <section id="<?= escape($seksjon['id']) ?>" class="mb-10 scroll-mt-6">
          <h2 class="mb-3 flex items-baseline gap-3 text-xl font-bold">
            <span class="text-krasj">§ <?= $nr + 1 ?></span>
            <?= escape($seksjon['tittel']) ?>
          </h2>

          <?php foreach ($seksjon['avsnitt'] as $avsnitt): ?>
            <p class="mb-3 leading-relaxed text-ink/85"><?= escape($avsnitt) ?></p>
          <?php endforeach; ?>

          <?php if (isset($seksjon['merknad'])): ?>
            <div class="my-5 overflow-hidden rounded-md border border-ink bg-ink text-white shadow-[4px_4px_0_0_#F26419]">
              <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs">
                <span class="font-mono text-white/60"><?= escape($seksjon['merknad']['kode']) ?></span>
                <span class="h-2.5 w-2.5 rounded-full bg-krasj" aria-hidden="true"></span>
              </div>
              <div class="px-4 py-4">
                <p class="mb-1 font-semibold"><?= escape($seksjon['merknad']['tittel']) ?></p>
                <p class="text-sm leading-relaxed text-white/80"><?= escape($seksjon['merknad']['tekst']) ?></p>
              </div>
            </div>
          <?php endif; ?>

          <?php if (!empty($seksjon['punkter'])): ?>
            <ul class="mt-3 space-y-2 pl-5 text-ink/85 marker:text-krasj list-disc">
              <?php foreach ($seksjon['punkter'] as $punkt): ?>
                <li class="leading-relaxed"><?= escape($punkt) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </section>
      <?php endforeach; ?>
    </article>
  </div>
</div>

<?php
require __DIR__ . '/includes/footer.php';
?>
