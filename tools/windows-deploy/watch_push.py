"""Retired Windows poller; GitHub Actions is now the only automatic publication path."""


def validate_delta(names):
    """Retained for offline release-boundary regression coverage."""
    for name in names:
        if name.endswith('.sql') or '/migrations/' in name or name.startswith(('app/Updates/', 'tools/windows-deploy/')) or name.endswith(('/module.json','/plugin.json')):
            raise RuntimeError('Manual release review required: ' + name)


def main():
    raise RuntimeError('Windows polling is inactive and retired. Use the GitHub DreamHost SSH publication workflow.')


if __name__ == '__main__':
    main()
