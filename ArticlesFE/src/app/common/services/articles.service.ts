import { HttpClient } from '@angular/common/http';
import { Injectable } from '@angular/core';
import { ArticlesDto } from '../dtos/articles.dto';
import { Observable } from 'rxjs';
import { map } from 'rxjs/operators';


@Injectable({
  providedIn: 'root'
})

export class ArticlesService {
  private readonly baseUrl = 'http://127.0.0.1:8000/api/v1/articles';
  constructor(
    private readonly httpClient: HttpClient
  ) { }

  public getHighlightArticles() {
    return this.httpClient.get<{data: ArticlesDto[]}>(`${this.baseUrl}/highlight`).pipe(
      map(response => response.data)
    );
  }

  public getHomeListArticles(createdAt: Date | null) {
    const params: any = {};

    if (createdAt) {
      params.createdAt = createdAt;
    }

    return this.httpClient.get<{data: ArticlesDto[]}>(`${this.baseUrl}/homeList`, {params}).pipe(
      map(response => response.data)
    );
  }
}
