This folder is for theme assets (images, fonts, css).

Please copy the following from the React project into this theme folder to enable full styling and images:

1. Copy `src/index.css` -> `assets/css/index.css`
2. Copy the entire `src/assets` directory -> `assets/images`
   (Preserve filenames so templates reference images correctly.)

Why manual copy? Binary image files cannot be reliably created by this generator. After copying, activate the theme in WordPress and the styles and images will load.
