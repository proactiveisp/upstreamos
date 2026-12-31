#!/usr/bin/env bash
set -euo pipefail

: "${UPSTREAMOS_USERNAME:?Set UPSTREAMOS_USERNAME}"
: "${UPSTREAMOS_PASSWORD:?Set UPSTREAMOS_PASSWORD}"
: "${UPSTREAMOS_HOSTING_ID:=170852311}"

if [[ "${ALLOW_MUTATION:-}" != "yes" ]]; then
  echo "This action schedules hosting cancellation. Set ALLOW_MUTATION=yes to proceed." >&2
  exit 1
fi

curl --fail-with-body --silent --show-error \
  --user "$UPSTREAMOS_USERNAME:$UPSTREAMOS_PASSWORD" \
  --data-urlencode 'endpoint=hosting' \
  --data-urlencode 'action=delete' \
  --data-urlencode "id=$UPSTREAMOS_HOSTING_ID" \
  --data-urlencode 'testmode=true' \
  --data-urlencode 'debug=true' \
  --data-urlencode 'date=today' \
  'https://za.proactiveisp.com/api/'
