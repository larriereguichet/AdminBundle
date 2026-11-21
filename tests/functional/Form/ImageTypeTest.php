<?php

declare(strict_types=1);

namespace LAG\AdminBundle\Tests\Functional\Form;

use LAG\AdminBundle\Entity\Image;
use LAG\AdminBundle\Form\Type\Image\ImageType;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * An image row left untouched by the administrator used to reach the database as a null path on a column
 * that does not accept one, which failed the whole save with an error naming the column rather than the
 * field.
 */
final class ImageTypeTest extends KernelTestCase
{
    #[Test]
    public function itRejectsAnImageWithNeitherFileNorPath(): void
    {
        $form = $this->createForm(new Image());
        $form->submit(['file' => null]);

        self::assertFalse($form->isValid());
        self::assertCount(1, $form->get('file')->getErrors());

        // A FormError added by hand is printed as is by the theme, so the message has to arrive
        // translated. A missing catalogue entry shows up here as the bare key.
        self::assertSame('Choose a file, or remove the image', $form->get('file')->getErrors()[0]->getMessage());
    }

    #[Test]
    public function itTranslatesTheErrorForTheCurrentLocale(): void
    {
        $form = $this->createForm(new Image(), 'fr');
        $form->submit(['file' => null]);

        self::assertSame(
            "Choisissez un fichier, ou supprimez l'image",
            $form->get('file')->getErrors()[0]->getMessage(),
        );
    }

    #[Test]
    public function itAcceptsAnImageThatAlreadyHasAPath(): void
    {
        $image = new Image();
        $image->setPath('uploads/existing.png');

        $form = $this->createForm($image);
        $form->submit(['file' => null]);

        // Editing a row without replacing its file is the common case and must stay valid.
        self::assertTrue($form->isValid());
    }

    #[Test]
    public function itAcceptsAnImageWithAnUploadedFile(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'lag_admin_image');
        file_put_contents($path, 'content');

        $form = $this->createForm(new Image());
        $form->submit(['file' => new UploadedFile($path, 'image.png', 'image/png', null, true)]);

        self::assertTrue($form->isValid());

        unlink($path);
    }

    #[Test]
    public function itLeavesAnOptionalImageEmpty(): void
    {
        $form = $this->createForm(null, options: ['required' => false, 'data_class' => Image::class]);
        $form->submit(['file' => null]);

        // An optional single image left empty must give no image at all, rather than an empty one that
        // the missing file check then rejects.
        self::assertTrue($form->isValid());
        self::assertNull($form->getData());
    }

    /** @param array<string, mixed> $options */
    private function createForm(?Image $image, ?string $locale = null, array $options = []): FormInterface
    {
        self::bootKernel();

        if ($locale !== null) {
            self::getContainer()->get('translator')->setLocale($locale);
        }
        /** @var FormFactoryInterface $formFactory */
        $formFactory = self::getContainer()->get('form.factory');

        return $formFactory->create(ImageType::class, $image, ['csrf_protection' => false] + $options);
    }
}
