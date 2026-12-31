#!/usr/bin/env bash
set -euo pipefail
curl --user "${UPSTREAMOS_USERNAME:?}:${UPSTREAMOS_PASSWORD:?}" \
  --data-urlencode 'endpoint=domains' \
  --data-urlencode 'action=search' \
  --data-urlencode 'testmode=true' \
  --data-urlencode 'sld=xiigroupp,texaus' \
  --data-urlencode 'tld=co.za' \
  https://za.proactiveisp.com/api/
