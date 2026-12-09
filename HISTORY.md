v2.0:
- the PHPDoc of the operation attributes accepts what the bundle already handles, so phpstan no longer
  rejects a valid configuration: `contextualLinks` and `itemLinks` are `array<int|string, Link|string>`,
  a list of operation names or of `Link` included, and `routeParameters` and `redirectRouteParameters`
  are `array<int|string, mixed>`, where an int key maps the property of the same name
- BREAKING: PHP 8.5 is the minimum version, and the bundle is tested on PHP 8.5 and 8.6. PHP 8.4
  is no longer supported: upgrade PHP before upgrading the bundle
- the filter panel fits its fields instead of spanning the whole content width, keeps each field at a
  usable width, and aligns the fields on their bottom edge, so that a date range, which stacks its
  legend above its labels, lines up with the fields around it
- a date property renders nothing for a null date, which the date filters formatted as the current
  date, and skips its date part when `dateFormat` is "none", which printed a raw ICU pattern. A time
  only column is `#[Date(dateFormat: 'none', timeFormat: 'short')]`
- the filter form translates its labels and choices in the domain of the resource. It set no domain, so
  they were displayed as raw translation keys. A filter can still declare its own `translation_domain` in
  its form options
- a property without its own `translationDomain` translates its values in the domain of its resource,
  as the grid headers already did. The property templates fell back on the "messages" domain, so the
  values of a map or a boolean property were displayed as raw translation keys
- the filter form is rendered on index pages again, above the grid, for an operation that declares
  filters. It was commented out, so filters could only be applied through the query string. The form is
  a native `<details>` disclosure, open when the list is filtered, styled with Bootstrap 5 and
  bootstrap-icons instead of Font Awesome. The `lag_admin:filters` component is now registered, and
  `DateRangeType` renders its two dates side by side
- the `DateRangeFilter` filters a date or datetime property between two optional dates, both days
  included: `new DateRangeFilter(name: 'publishedAt')`. Its `DateRangeType` form submits
  `['from' => ?DateTimeImmutable, 'to' => ?DateTimeImmutable]`, "from" at the start of its day and "to"
  at its end, and a date left empty leaves the range open on that side. It is applied as a `between`
  text filter, whose value can also be such an array of named bounds
- a text filter declared without `properties` filters on the property of its name. It left the query
  unfiltered, since its applicator had no column to compare
- SECURITY: the `between` comparator of a text filter binds its bounds as query parameters. It spliced
  the submitted values into the DQL, which was an injection from the filter form; it only stayed out of
  reach because an inverted check rejected every valid pair of bounds. The value is an array of two
  bounds, and an empty bound leaves the range open on that side
- a filter left empty in the filter form is no longer applied. Every field of the form was, so an `equals`
  filter left blank compared the column against null and emptied the list. A value is empty when it is
  null, an empty string, or an array or collection whose every element is empty
- `ImageUploader::removeImage()` deletes the stored file again. It nulled the path before reading it, so
  Flysystem received null and the file stayed in the storage. An image never uploaded, or whose file is
  already gone, is now detached without touching the storage
- BREAKING: `ImageAwareInterface::setImage()` accepts null, so that a single image can be optional. An
  implementation declaring a non nullable parameter has to widen it to `?ImageInterface`. Saving an
  `ImageAwareInterface` entity without an image no longer fails on a TypeError in the upload listener,
  and `ImageAwareTrait::setImage(null)` no longer fails on a call on null
- BREAKING: `ImageTrait` moved from `LAG\AdminBundle\Image` to `LAG\AdminBundle\Entity`, next to the
  `Image` entity, since it carries the Doctrine mapping. Update the `use` statement of every entity using it
- BREAKING: `ImageInterface` gains `getFilter()` and `setFilter()`, and `ImageTrait` a nullable `filter`
  column holding the name of the LiipImagine filter set the image is rendered with. Generate a Doctrine
  migration for every entity using the trait. A class implementing `ImageInterface` without the trait has
  to add both methods
- the `lag_admin:image` Twig component renders an image, or the image of an `ImageAwareInterface` object,
  through a LiipImagine filter set: `<twig:lag_admin:image :image="product" filter="my_filter" alt="..." />`.
  The `filter` passed to the component wins over the one stored on the image, and `lag_admin_full` is used
  when neither is set. Nothing is rendered for a missing image or an image without a path. The component
  is registered only when LiipImagineBundle is enabled, and needs its routes imported
- BREAKING: `LAG\AdminBundle\Twig\Component\Cell\ImageComponent` is removed. It was registered under
  the same `lag_admin:image` name and rendered a template that did not exist
- SECURITY: the `permissions` declared on a resource or an operation are enforced again. AccessListener
  was tagged on kernel.request with no priority, so it ran before InitializeResourceContextListener
  filled the resource context at -255; it found no operation, returned without voting, and granted
  access instead of denying it. An application relying on `permissions` alone for its access control
  had no protection at all, and nothing reported an error
- BREAKING: rich text is edited with Trix and stored as HTML instead of being edited with Quill and
  stored as a Delta JSON document. Convert the existing columns before upgrading, while
  `nadar/quill-delta-parser` is still installable: `(new Lexer($delta))->render()` turns a stored
  Delta into the HTML the new editor expects. A column left in the Delta format is displayed as its
  raw JSON
- BREAKING: the `lag_admin_rich_text` Twig filter, the `RichTextRendererInterface` and the
  `LAG\AdminBundle\Bridge\QuillJs` namespace are removed. Rich text needs no rendering pass now that
  it is stored as HTML: use `|sanitize_html('lag_admin_rich_text')`, from symfony/html-sanitizer
- BREAKING: the `toolbar` option of the rich text form type takes a flat list of Trix button names,
  where it used to take the nested Quill toolbar definition. `true` keeps the whole toolbar, `false`
  hides it. File attachments are off unless `attachFiles` is listed, because Trix inlines dropped
  files as data URIs when no upload endpoint is wired
- rich text submitted by an editor is sanitized before it reaches the entity, through the
  `lag_admin_rich_text` sanitizer. Redeclaring `framework.html_sanitizer.sanitizers.lag_admin_rich_text`
  overrides the policy, but `framework.html_sanitizer` has to stay enabled: turning it off takes the
  `sanitize_html` filter away with it, and every rich text cell then fails to render
- an image row left without a file is rejected by the form instead of failing the save. An entry the
  administrator added and never filled submitted an image with neither an uploaded file nor a stored
  path, which the uploader skipped and the database refused on a non nullable path column, so the whole
  save died on an error naming a column rather than a field. The message is translated through
  `lag_admin.image.file_required` in the `admin` domain
- the English translation catalogue is no longer empty. An application running in English displayed the
  raw translation keys for every string the bundle ships
- BREAKING: the collection entry markup moved from the `collection_item` Twig macro to a
  `lag_admin_collection_item` block, so it can be overridden — a macro cannot be. A theme overriding it
  has to extend `@LAGAdmin/forms/theme.html.twig`, and derive what it needs from `form`:
  `form.vars.name` is the entry index, the collection options sit on `form.parent.vars`
- the delete link of a collection entry no longer carries `glyphicon glyphicon-remove` and `text-right`,
  which are Bootstrap 3 class names and rendered nothing in the Bootstrap 5 layout the theme extends: the
  button had no icon and no alignment. It is now a lighter `btn btn-sm btn-outline-danger`, and the
  unconditional `<br/>` that padded the row is gone
- BREAKING: `ImagesAwareInterface` no longer declares `addImage()` and `removeImage()`. An entity
  using `ImagesAwareTrait` is unaffected, since the trait still provides them. The contract was
  keeping out any entity holding its own image class, because `addImage(ItsOwnImage $image)` cannot
  implement an inherited `addImage(ImageInterface $image)` — narrowing a parameter is illegal — and
  the upload listener only ever reads the collection. Code type hinting `ImagesAwareInterface` to
  call the mutators has to type hint the entity or the trait instead
- the collection widget numbers the next entry after the last rendered one. It announced one index
  too far, so adding an entry to a collection that already had some left a hole in the submitted
  keys and the entry at the missing index came back empty
- BREAKING: a grid property condition is evaluated before the property value is mapped. The
  condition expression receives the row entity where it used to receive the mapped cell value.
  This covers `data`, `this` and `object` alike: ConditionMatcher binds the three to the same
  value, so swapping one for another is not a migration. Read the value from the entity, or
  keep using `resource`, which has always been the row entity
- a property condition now short circuits the value mapping, so it can guard a property path
  that is not readable on every row
- compound property children are built through the whole cell builder chain, so their own
  condition and roles are still checked
- a grid with no row renders its table and its empty message again, instead of rendering
  nothing at all
- a collection entry property no longer has to be named

v1.0:
- add filters
- file exporters : array type, association
- move export logic into a separate service
- add possibility to have tab in generated forms
- add configuration for custom url for actions
- add configuration for custom actions
- handling new Symfony bootstrap layout
- bootstrap theme
- file exporters : array type, association
- adding Admin own translation pattern
- move default configuration in a separate and configurable event listener
- remove dependence to container for routing loader
- inject admin list form type
- creating an action view to generate action link
- remove hardcoded id property and use metadata tu get primary key
- removing container dependence in routing loader
- making batch actions configurable and disabled
- make interfaces for factories to allow overriding by third party
- adding simple mass edit
- unify load entities method with a FilterObject as parameter for load method
- add configuration to disable flash message and logs in message handler
- use an Interface for MessageHandler and a getter in Admin class
- use ContainerAwareInterface for FieldFactory (and maybe for ContainerTrait)
- add configuration for entity getLabel method
- add an adapter to pagination to allow to change pager
- adding translation pattern for admin (and not only in configuration)
- add possibility to have tab in generated forms
- improve customActions template
- make delete form dynamic (@see CRUDController l.214)
- configure application date format (filename export, displayed date...)
- add configuration for custom url for actions (waiting for ActionBundle ?)
- documentation
- handle custom actions for edit form (enable user for example) (WIP)
- configure application date format (filename export, displayed date...) (WIP)
- localization (rest field label in edit mode)
- remove dependency with container in action configuration (=> move camelize method in a trait)
- use translation in twig instead for flash messages
-----------------------------------------------

v0.4: 
 - Refactor configuration management (one unified interface, configureOptions in Configuration classes)
 - Move Action* in its own folder
 - Handle menu with KNPMenu bundle
 - Improve documentation
 - Fix assets management
 
 
-----------------------------------------------

v0.3:
Features:
- [DONE] basic unit testing
- [DONE] handling new Symfony bootstrap layout
- [DONE] adding mass edit
- [DONE] improve admin and action name from request (use default parameters in routing instead)
- [DONE] update to Symfony 3.x 
- [DONE] add config for order entities in list view
- [DONE] add format for date in list
- [DONE] add link type in list
- [DONE] batch actions

Bug fixes :
- fix bug when deleting entity with integrity constraint
- fix bug with FOSUser column sorting
- fixing columns order in export


Bug fixes :
- fix bug when deleting entity with integrity constraint
- fix bug with FOSUser column sorting
- fix bug when sorting columns with relations
- fixing columns order in export
- fix bug in list on column title when property has a uppercase character (eg: publicationDate should be Publication Date)
- add default actions configuration in list (edit+delete) in ExtraConfiguration subscriber

-----------------------------------------------

v0.2:
Features:
- [DONE] add column sort
- [DONE] handle basic permissions
- [DONE] add dynamic admin or config by event
- [DONE] add exporters
- [DONE] basic documentation
- [DONE] changing admin generated routes default names with dots

Bug fixes :
- [DONE] fixing bug in list with array fields (doctrine "array" type")
- [DONE] fixing bug when User is null if 404 permissions method
- [DONE] fixing bug if a prefix was added in routing admin routing import
- [DONE] fixing empty text on deletion when an entity have no label property
- [DONE] fixing bug in filename when exporting (always .csv)
- [DONE] fixing bug in date time fields when exporting
- [DONE] fixing bug in array fields when exporting
- [DONE] fixing bug in action configuration merge on export property (is override)

-----------------------------------------------

v0.1:
The void into the black darkness
