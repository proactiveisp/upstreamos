#!/usr/bin/env bash
set -euo pipefail

: "${UPSTREAMOS_USERNAME:?Set UPSTREAMOS_USERNAME}"
: "${UPSTREAMOS_PASSWORD:?Set UPSTREAMOS_PASSWORD}"
: "${UPSTREAMOS_HOSTING_ID:=911649495}"
: "${UPSTREAMOS_HOSTING_PACKAGE:=standard}"

if [[ "${ALLOW_MUTATION:-}" != "yes" ]]; then
  echo "This action schedules a hosting package change. Set ALLOW_MUTATION=yes to proceed." >&2
  exit 1
fi

curl --fail-with-body --silent --show-error \
  --user "$UPSTREAMOS_USERNAME:$UPSTREAMOS_PASSWORD" \
  --data-urlencode 'endpoint=hosting' \
  --data-urlencode 'action=change' \
  --data-urlencode "id=$UPSTREAMOS_HOSTING_ID" \
  --data-urlencode "name=$UPSTREAMOS_HOSTING_PACKAGE" \
  --data-urlencode 'testmode=true' \
  --data-urlencode 'debug=true' \
  'https://za.proactiveisp.com/api/'
