# email-guard-data

Versioned data artifacts for [Email-Guard](https://github.com/Emailsherlock1/email-guard-spec):
one source, consumed by every core library.

## What's in here

| File | Format | Contents |
|------|--------|----------|
| [disposable-snapshot.json.gz](disposable-snapshot.json.gz) | [email-guard-disposable/1](https://github.com/Emailsherlock1/email-guard-spec/blob/main/SPEC.md#91-disposable-snapshot) | Known disposable-mail domains, exported from EmailSherlock's live list (upstream sync plus manual additions) |

The reserved-TLD list is *not* here: it changes on the timescale of RFCs and
ships as part of the spec itself (section 4.2).

## Versioning

Calendar versions, one git tag per release: `v2026.06.13`. The `version`
field inside the artifact matches the tag.

Core libraries pin a tag and embed the artifact at build time. No live
fetching: the offline protection of every Email-Guard integration stays
identical per release across languages.

```
https://raw.githubusercontent.com/Emailsherlock1/email-guard-data/<tag>/disposable-snapshot.json.gz
```

## How releases are built

The list lives in EmailSherlock's `verify_disposable_domain` table (synced
daily from upstream, plus manual additions). A release is the table export
run through [bin/build.php](bin/build.php), committed, and tagged. The
automated export job in the main application takes over this process; until
then releases are cut manually.

## License

MIT, see [LICENSE](LICENSE). The domain list aggregates the
[disposable/disposable-email-domains](https://github.com/disposable/disposable-email-domains)
upstream (also MIT) with EmailSherlock's own additions.
