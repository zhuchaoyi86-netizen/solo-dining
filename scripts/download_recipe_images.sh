#!/usr/bin/env bash
set -u

project_dir="$(cd "$(dirname "$0")/.." && pwd)"
output_dir="$project_dir/uploads/recipes"
mkdir -p "$output_dir"

records=(
  "1|stir-fried,pork"
  "2|tomato,scrambled,eggs"
  "3|stir-fried,vegetables"
  "4|steamed,pork"
  "5|pork,rib,soup"
  "6|xiaolongbao,dumplings"
  "7|scallion,noodles"
  "8|latte,coffee"
  "9|basque,cheesecake"
  "10|sirloin,steak"
  "11|vegetable,salad"
  "12|bolognese,pasta"
  "13|americano,coffee"
  "14|tiramisu"
  "15|lamb,hotpot"
  "16|tofu,hotpot"
  "17|fish-flavored,pork"
  "18|sichuan,boiled,pork"
  "19|coconut,latte"
  "20|brown,sugar,latte"
  "21|chicken,curry"
  "22|naan,bread"
  "23|bigmac,hamburger"
  "24|spicy,chicken,wings"
  "25|peking,pork"
  "26|zhajiangmian,noodles"
  "27|chicken,burger"
  "28|french,fries"
  "29|fish,burger"
  "30|strawberry,milkshake"
  "31|yogurt,milk"
  "32|taro,milk"
  "33|mala,hotpot"
  "34|plum,juice"
  "35|avocado,chicken,salad"
  "36|oat,latte"
  "37|cream,croissant"
  "38|fruit,crepe,cake"
  "39|caramel,macchiato"
  "40|blueberry,muffin"
  "41|roasted,chicken,wings"
  "42|mashed,potato"
  "43|hazelnut,latte"
  "44|chocolate,lava,cake"
  "45|congee,pork,egg"
  "46|chinese,chive,pie"
  "47|seafood,congee"
  "48|dim,sum,chicken,feet"
  "49|middle-eastern,grilled,meat"
  "50|hummus"
)

for record in "${records[@]}"; do
  IFS='|' read -r pid tags <<< "$record"
  destination="$output_dir/recipe-${pid}.jpg"
  source_url="https://loremflickr.com/800/560/${tags}?lock=$((600 + pid))"
  if curl -LsS --retry 2 --retry-delay 1 --max-time 50 \
    -A "Mozilla/5.0" -o "$destination" "$source_url" &&
    file --brief --mime-type "$destination" | rg -q '^image/' &&
    test "$(wc -c < "$destination")" -gt 8000; then
    printf 'OK %s %s\n' "$pid" "$tags"
  else
    rm -f "$destination"
    printf 'FAILED %s %s\n' "$pid" "$tags" >&2
  fi
done
