# **Clean Media folder from malware files**

The module runs every 15 minutes and cleans the media folder from malware files.

## Installation

composer require tinx/media-cleaner

```bash
composer require tinx/media-cleaner
```
## Appendix
Remember to protect the media folder with this nginx code. This code will prevent from executing the files in the folders.

```bash
# Learn more here: https://sansec.io/research/magento-polyshell

location ~* ^/(?:pub/)?media/custom_options {
    return 403;
}
```

## Contributing

Pull requests are welcome. For major changes, please open an issue first
to discuss what you would like to change.

Please make sure to update tests as appropriate.

## License

[MIT](https://choosealicense.com/licenses/mit/)

## Credits
- [Rene Donkers](https://github.com/lostofpixels)
