<?php

if (! defined('ABSPATH')) {
	exit;
}

final class WPF_I18n
{
	/**
	 * @var array<string, string>
	 */
	private $nb_translations = array(
		'WP Folders' => 'WP Folders',
		'WP Folders Settings' => 'WP Folders Innstillinger',
		'WP Folders Media Library' => 'WP Folders Mediebibliotek',
		'Media Folders' => 'Mediamapper',
		'Folders' => 'Mapper',
		'All Media' => 'Alle medier',
		'Compress images' => 'Komprimer bilder',
		'JPEG, PNG, and WebP originals are compressed during upload. GIF, SVG, AVIF, PDF, and other formats are skipped. If the value is 100%, compression is disabled.' => 'JPEG-, PNG- og WebP-originaler komprimeres ved opplasting. GIF, SVG, AVIF, PDF og andre formater hoppes over. Hvis verdien er 100 %, er komprimering deaktivert.',
		'A lower percentage means stronger compression for supported image formats.' => 'En lavere prosent betyr sterkere komprimering for støttede bildeformater.',
		'Create Folder' => 'Opprett mappe',
		'Create Subfolder' => 'Opprett undermappe',
		'Rename' => 'Gi nytt navn',
		'Delete' => 'Slett',
		'Close' => 'Lukk',
		'Select multiple' => 'Velg flere',
		'Cancel' => 'Avbryt',
		'Delete permanently' => 'Slett permanent',
		'Confirm permanent delete' => 'Er du sikker på at du vil slette de valgte filene permanent?',
		'Folder name' => 'Mappenavn',
		'Confirm delete' => 'Bekreft sletting',
		'Current folder' => 'Gjeldende mappe',
		'Folder created.' => 'Mappe opprettet.',
		'Folder updated.' => 'Mappe oppdatert.',
		'Folder deleted.' => 'Mappe slettet.',
		'Attachments deleted.' => 'Filene ble slettet.',
		'Attachments moved.' => 'Vedlegg flyttet.',
		'Select at least one file first.' => 'Velg minst én fil først.',
		'Name cannot be empty.' => 'Navnet kan ikke være tomt.',
		'You do not have permission to manage folders.' => 'Du har ikke tilgang til å administrere mapper.',
		'Unexpected server response.' => 'Uventet svar fra serveren.',
		'Unassigned' => 'Ikke tildelt',
		'Folder' => 'Mappe',
		'No folders yet.' => 'Ingen mapper ennå.',
		'Choose target folder' => 'Velg målmappe',
		'Search media' => 'Søk i medier',
		'Upload files' => 'Last opp filer',
		'Transferring files...' => 'Overfører filer...',
		'Files transferred.' => 'Filene er overført.',
		'Server is processing uploaded files...' => 'Serveren behandler de opplastede filene...',
		'Upload failed.' => 'Opplasting mislyktes.',
		'Transferring %1$s of %2$s' => 'Overfører %1$s av %2$s',
		'Transferring 0 B of 0 B' => 'Overfører 0 B av 0 B',
		'Choose files' => 'Velg filer',
		'Drag files here to upload' => 'Slipp filer for å laste opp',
		'Or' => 'Eller',
		'Maximum upload file size: %s.' => 'Maksimal filstørrelse for opplasting: %s.',
		'Move to folder' => 'Flytt til mappe',
		'No files found in this folder.' => 'Ingen filer funnet i denne mappen.',
		'Selected files:' => 'Valgte filer:',
		'Loading media...' => 'Laster medier...',
		'Upload completed.' => 'Opplasting fullført.',
		'View mode' => 'Visningsmodus',
		'Previous' => 'Forrige',
		'Next' => 'Neste',
		'Upload date' => 'Dato for opplasting',
		'Uploaded by' => 'Lastet opp av',
		'File type' => 'Filtype',
		'File size' => 'Filstørrelse',
		'Dimensions' => 'Bredde og høyde',
		'View media file' => 'Se mediefilen',
		'Edit more details' => 'Rediger flere detaljer',
		'File URL' => 'Fil-URL',
		'Close modal' => 'Lukk',
		'Edit image' => 'Rediger bilde',
		'View' => 'Vis',
		'Edit' => 'Rediger',
		'Download file' => 'Last ned fil',
		'Detached' => '(Frakoblet)',
		'Attachment details' => 'Vedleggsdetaljer',
		'File details' => 'Filinformasjon',
		'Filename' => 'Filnavn',
		'Date' => 'Dato',
		'URL' => 'URL',
		'URL copied' => 'URL kopiert',
		'Failed to copy URL.' => 'Kunne ikke kopiere URL.',
		'Media Library' => 'Mediebibliotek',
		'Showing %1$s of %2$s media items' => 'Viser %1$s av %2$s mediaelementer',
		'Load more' => 'Last inn mer',
		'Media library size' => 'Størrelse',
		'Show media library size' => 'Vis størrelsen på mediebiblioteket',
		'This can be slower on large media libraries because WordPress may need to count many files.' => 'Dette kan gå tregere i store mediebibliotek fordi WordPress kan måtte telle mange filer.',
		'Alt text' => 'Alternativ tekst',
		'Title' => 'Tittel',
		'Caption' => 'Bildetekst',
		'Description' => 'Beskrivelse',
		'Copy URL to clipboard' => 'Kopier URL til utklippstavlen',
		'Learn how to describe the purpose of the image.' => 'Lær hvordan du beskriver hensikten med bildet.',
		'Leave empty if the image is purely decorative.' => 'La stå tomt hvis bildet er rent dekorativt.',
		'Required fields are marked with *' => 'Obligatoriske felt er merket med *',
		'All media files' => 'Alle mediefiler',
		'Images' => 'Bilder',
		'Audio' => 'Lyd',
		'Video' => 'Video',
		'Documents' => 'Dokumenter',
		'Spreadsheets' => 'Regneark',
		'Archives' => 'Arkiver',
		'Unattached' => 'Ikke vedlagt',
		'Mine' => 'Mine',
		'All dates' => 'Alle datoer',
		'Grid view' => 'Rutenettvisning',
		'List view' => 'Listevisning',
		'File' => 'Fil',
		'Author' => 'Forfatter',
		'Uploaded to' => 'Lastet opp til',
		'Comments' => 'Kommentarer',
		'Bulk actions' => 'Massehandlinger',
		'Apply' => 'Bruk',
		'items' => 'elementer',
		'of' => 'av',
		'Settings saved.' => 'Innstillingene er lagret.',
		'Media Library access' => 'Tilgang til mediebibliotek',
		'Create separate menu item for the WP Folders media library' => 'Opprett eget menypunkt for WP Folders-mediebiblioteket',
		'Keep the standard WordPress library and show WP Folders as a separate item under Media.' => 'Behold standard WordPress-mediebibliotek og vis WP Folders som et eget punkt under Media.',
		'Redirect the standard Media Library to WP Folders' => 'Omdiriger standard mediebibliotek til WP Folders',
		'Use WP Folders when clicking Media > Library and hide the separate WP Folders media library menu item.' => 'Bruk WP Folders når du klikker Medier > Bibliotek og skjul det separate menypunktet for WP Folders-mediebiblioteket.',
		'Media library items per page' => 'Antall filer per side i mediebiblioteket',
		'Choose how many media files should be shown per page in WP Folders.' => 'Velg hvor mange mediefiler som skal vises per side i WP Folders.',
		'Files per row in grid view' => 'Antall filer per rad i grid-visning',
		'Choose how many media files should be shown in one row when using grid view on large screens.' => 'Velg hvor mange mediefiler som skal vises i én rad i grid-visning på store skjermer.',
		'About WP Folders' => 'Om WP Folders',
		'WP Folders organizes media files into virtual folders without moving, copying, or changing the physical files inside the WordPress uploads directory.' => 'WP Folders organiserer mediefiler i virtuelle mapper uten å flytte, kopiere eller endre de fysiske filene i WordPress-opplastingsmappen.',
		'Files and URLs' => 'Filer og URL-er',
		'The plugin does not change file paths, file names, or URLs. All files remain in the standard WordPress uploads structure.' => 'Utvidelsen endrer ikke filbaner, filnavn eller URL-er. Alle filer blir liggende i den vanlige WordPress uploads-strukturen.',
		'If the plugin is removed, all folders created by WP Folders and all folder relationships will be deleted. The media files themselves are not affected, and existing file URLs continue to work as before.' => 'Hvis pluginen fjernes, vil alle mapper opprettet av WP Folders og alle koblinger til disse mappene bli slettet. Selve mediefilene blir ikke påvirket, og eksisterende fil-URL-er vil fortsatt fungere som før.',
		'If you install the plugin again later, the folders must be created again.' => 'Hvis du installerer pluginen på nytt senere, må mappene opprettes på nytt.',
		'Database' => 'Database',
		'WP Folders does not create its own custom database tables. The plugin uses WordPress existing data structures, including attachments, taxonomy relationships, and regular options.' => 'WP Folders oppretter ikke egne egendefinerte databasetabeller. Pluginen bruker WordPress sine eksisterende datastrukturer, blant annet vedlegg, taksonomi-relasjoner og vanlige innstillinger.',
		'Features' => 'Funksjoner',
		'Create folders and subfolders for media files.' => 'Opprett mapper og undermapper for mediefiler.',
		'Move files between folders without changing their physical location.' => 'Flytt filer mellom mapper uten å endre fysisk plassering.',
		'Use a dedicated media library with grid and table view.' => 'Bruk et eget mediebibliotek med rutenett- og tabellvisning.',
		'Filter files by folder, file type, date, and search.' => 'Filtrer filer etter mappe, filtype, dato og søk.',
		'Edit metadata such as alt text, title, caption, and description.' => 'Rediger metadata som alt-tekst, tittel, bildetekst og beskrivelse.',
		'Visually sort files in grid view.' => 'Sorter filer visuelt i grid-visning.',
		'Use bulk actions and pagination in table view.' => 'Bruk massehandlinger og paginering i tabellvisning.',
		'Upload panel' => 'Opplastingspanel',
		'Always show upload panel' => 'Vis alltid opplastingspanelet',
		'Show the upload panel by default when opening the WP Folders media library. The Upload files button will still work as a toggle.' => 'Vis opplastingspanelet som standard når WP Folders-mediebiblioteket åpnes. Knappen «Last opp filer» viser og skjuler det fortsatt.',
		'Save settings' => 'Lagre innstillinger',
	);

	public function load_textdomain()
	{
		load_plugin_textdomain('wp-folders', false, dirname(plugin_basename(WPF_PLUGIN_FILE)) . '/languages');
	}

	public function translate($text)
	{
		$translated = __($text, 'wp-folders');
		if ($translated !== $text) {
			return $translated;
		}

		$locale = determine_locale();
		if (0 === strpos($locale, 'nb_') || 0 === strpos($locale, 'nn_') || 0 === strpos($locale, 'no_')) {
			return $this->nb_translations[$text] ?? $text;
		}

		return $text;
	}
}
