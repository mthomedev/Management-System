FROM php:alpine

RUN apk update -y && apk upgrade -y

WORKDIR /app

COPY . .

CMD ["sleep", "infinity"]
